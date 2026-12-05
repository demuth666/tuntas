<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Models\Agency;
use App\Models\LetterType;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class LetterWorkflowServiceTest extends TestCase
{
    use RefreshDatabase;

    private LetterWorkflowService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(LetterWorkflowService::class);
    }

    public function test_create_request_persists_letter_attachments_and_initial_status_log(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create([
            'code' => 'OBS',
            'name' => 'Surat Izin Observasi',
            'is_active' => true,
        ]);
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);

        $files = [
            UploadedFile::fake()->create('proposal.pdf', 250, 'application/pdf'),
            UploadedFile::fake()->image('ktm.png'),
        ];

        $letterRequest = $this->service->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Metode Penelitian Sosial',
            'group_members' => [
                ['name' => 'Anggota Satu', 'nim' => '22011010'],
                ['name' => '', 'nim' => ''],
            ],
            'purpose' => 'Melakukan observasi lapangan mengenai layanan sosial.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ], $files);

        $this->assertSame(LetterStatus::SUBMITTED, $letterRequest->status);
        $this->assertSame(ReceiptStatus::PENDING, $letterRequest->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letterRequest->response_status);
        $this->assertCount(1, $letterRequest->group_members);
        $this->assertSame('Anggota Satu', $letterRequest->group_members[0]['name']);

        $this->assertCount(2, $letterRequest->attachments);
        foreach ($letterRequest->attachments as $attachment) {
            Storage::disk('supabase')->assertExists($attachment->file_path);
            $this->assertStringStartsWith("attachments/{$letterRequest->id}/", $attachment->file_path);
        }

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letterRequest->id,
            'user_id' => $student->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => null,
            'new_status' => LetterStatus::SUBMITTED->value,
        ]);
    }

    public function test_transition_methods_write_separate_audit_logs_and_enforce_revision_note(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        $letterRequest = $this->service->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Skripsi',
            'purpose' => 'Pengumpulan data primer penelitian skripsi.',
            'planned_date' => now()->addDays(10)->toDateString(),
        ]);

        // Returning for revision without a note must fail
        try {
            $this->service->transitionMainStatus($letterRequest, LetterStatus::REVISION_NEEDED, $admin, '   ');
            $this->fail('Expected InvalidArgumentException when revision note is blank.');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('Catatan revisi wajib diisi', $e->getMessage());
        }

        $letterRequest = $this->service->transitionMainStatus(
            $letterRequest,
            LetterStatus::REVISION_NEEDED,
            $admin,
            'Lampirkan proposal BAB I-III.'
        );
        $this->assertSame(LetterStatus::REVISION_NEEDED, $letterRequest->status);
        $this->assertSame('Lampirkan proposal BAB I-III.', $letterRequest->revision_note);

        $letterRequest = $this->service->transitionReceiptStatus(
            $letterRequest,
            ReceiptStatus::RECEIVED,
            $instansi,
            'Berkas diterima di loket sekretariat.'
        );
        $this->assertSame(ReceiptStatus::RECEIVED, $letterRequest->receipt_status);
        $this->assertNotNull($letterRequest->received_at);

        $letterRequest = $this->service->transitionResponseStatus(
            $letterRequest,
            ResponseStatus::APPROVED,
            $instansi,
            'Permohonan penelitian disetujui.'
        );
        $this->assertSame(ResponseStatus::APPROVED, $letterRequest->response_status);
        $this->assertNotNull($letterRequest->responded_at);
        $this->assertSame('Permohonan penelitian disetujui.', $letterRequest->response_note);

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letterRequest->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::SUBMITTED->value,
            'new_status' => LetterStatus::REVISION_NEEDED->value,
        ]);
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letterRequest->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_RECEIPT,
            'old_status' => ReceiptStatus::PENDING->value,
            'new_status' => ReceiptStatus::RECEIVED->value,
        ]);
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letterRequest->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_RESPONSE,
            'old_status' => ResponseStatus::PENDING->value,
            'new_status' => ResponseStatus::APPROVED->value,
        ]);
    }

    public function test_revise_request_updates_fields_replaces_attachments_and_resets_status_to_submitted(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $otherStudent = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();
        $letterType = LetterType::create(['code' => 'WWN', 'name' => 'Surat Permohonan Wawancara', 'is_active' => true]);

        $letterRequest = $this->service->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Instansi Awal',
            'custom_agency_address' => 'Jl. Awal No. 1',
            'course_or_activity' => 'Wawancara Kebijakan',
            'purpose' => 'Wawancara awal untuk mata kuliah kebijakan publik.',
            'planned_date' => now()->addDays(4)->toDateString(),
        ], [
            UploadedFile::fake()->create('lama.pdf', 100, 'application/pdf'),
        ]);

        // Cannot revise while status is submitted
        $this->expectException(InvalidArgumentException::class);
        $this->service->reviseRequest($letterRequest, $student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Instansi Baru',
            'custom_agency_address' => 'Jl. Baru No. 2',
            'course_or_activity' => 'Wawancara Kebijakan',
            'purpose' => 'Tujuan revisi yang diperbarui.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ]);
    }

    public function test_revise_request_succeeds_when_revision_needed_and_belongs_to_student(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();
        $letterType = LetterType::create(['code' => 'WWN', 'name' => 'Surat Permohonan Wawancara', 'is_active' => true]);

        $letterRequest = $this->service->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Instansi Awal',
            'custom_agency_address' => 'Jl. Awal No. 1',
            'course_or_activity' => 'Wawancara Kebijakan',
            'purpose' => 'Wawancara awal untuk mata kuliah kebijakan publik.',
            'planned_date' => now()->addDays(4)->toDateString(),
        ], [
            UploadedFile::fake()->create('lama.pdf', 100, 'application/pdf'),
        ]);

        $oldAttachment = $letterRequest->attachments->first();

        $letterRequest = $this->service->transitionMainStatus(
            $letterRequest,
            LetterStatus::REVISION_NEEDED,
            $admin,
            'Perjelas tujuan wawancara dan perbarui lampiran.'
        );

        $revised = $this->service->reviseRequest(
            letterRequest: $letterRequest,
            student: $student,
            data: [
                'letter_type_id' => $letterType->id,
                'custom_agency_name' => 'Instansi Revisi',
                'custom_agency_address' => 'Jl. Revisi No. 10',
                'course_or_activity' => 'Wawancara Kebijakan Daerah',
                'purpose' => 'Wawancara mendalam dengan kepala bidang pelayanan.',
                'planned_date' => now()->addDays(8)->toDateString(),
            ],
            uploadedFiles: [UploadedFile::fake()->create('baru.pdf', 150, 'application/pdf')],
            removeAttachmentIds: [$oldAttachment->id],
        );

        $this->assertSame(LetterStatus::SUBMITTED, $revised->status);
        $this->assertNull($revised->revision_note);
        $this->assertSame('Instansi Revisi', $revised->custom_agency_name);
        $this->assertCount(1, $revised->attachments);
        $this->assertSame('baru.pdf', $revised->attachments->first()->file_name);

        Storage::disk('supabase')->assertMissing($oldAttachment->file_path);
        Storage::disk('supabase')->assertExists($revised->attachments->first()->file_path);

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $revised->id,
            'user_id' => $student->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::REVISION_NEEDED->value,
            'new_status' => LetterStatus::SUBMITTED->value,
        ]);
    }
}
