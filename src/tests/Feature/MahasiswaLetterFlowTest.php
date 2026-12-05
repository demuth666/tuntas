<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Livewire\Mahasiswa\CreateLetterRequest;
use App\Livewire\Mahasiswa\Dashboard as MahasiswaDashboard;
use App\Livewire\Mahasiswa\EditLetterRequest;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MahasiswaLetterFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_create_letter_request_with_registered_agency_group_members_and_attachments(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create(['phone' => '081234567890']);
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Dinas Sosial Kota', 'type' => 'Dinas', 'address' => 'Jl. Merdeka 1']);

        $fileOne = UploadedFile::fake()->create('proposal.pdf', 300, 'application/pdf');
        $fileTwo = UploadedFile::fake()->image('surat-tugas.jpg');

        Livewire::actingAs($student)
            ->test(CreateLetterRequest::class)
            ->set('form.letter_type_id', $letterType->id)
            ->set('form.course_or_activity', 'Observasi Pelayanan Publik')
            ->set('form.planned_date', now()->addDays(7)->toDateString())
            ->set('form.purpose', 'Melaksanakan observasi alur pelayanan masyarakat di Dinas Sosial.')
            ->set('form.phone', '081299998888')
            ->call('addGroupMember')
            ->set('form.group_members.0.name', 'Budi Santoso')
            ->set('form.group_members.0.nim', '22011009')
            ->set('form.agency_id', $agency->id)
            ->set('attachments', [$fileOne, $fileTwo])
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $letterRequest = LetterRequest::firstOrFail();

        $this->assertSame($student->id, $letterRequest->user_id);
        $this->assertSame($agency->id, $letterRequest->agency_id);
        $this->assertSame(LetterStatus::SUBMITTED, $letterRequest->status);
        $this->assertSame(ReceiptStatus::PENDING, $letterRequest->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letterRequest->response_status);
        $this->assertSame('081299998888', $student->fresh()->phone);
        $this->assertSame([['name' => 'Budi Santoso', 'nim' => '22011009']], $letterRequest->group_members);

        $this->assertCount(2, $letterRequest->attachments);
        foreach ($letterRequest->attachments as $attachment) {
            Storage::disk('supabase')->assertExists($attachment->file_path);
        }

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letterRequest->id,
            'status_type' => 'main',
            'new_status' => LetterStatus::SUBMITTED->value,
        ]);
    }

    public function test_mahasiswa_can_create_letter_request_with_manual_agency(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        Livewire::actingAs($student)
            ->test(CreateLetterRequest::class)
            ->set('form.letter_type_id', $letterType->id)
            ->set('form.course_or_activity', 'Penelitian Skripsi')
            ->set('form.planned_date', now()->addDays(14)->toDateString())
            ->set('form.purpose', 'Pengambilan data wawancara untuk skripsi ilmu pemerintahan.')
            ->set('form.phone', '081234567891')
            ->call('setAgencyMode', 'manual')
            ->set('form.custom_agency_name', 'Lembaga Kajian Daerah')
            ->set('form.custom_agency_address', 'Jl. Diponegoro No. 45')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('letter_requests', [
            'user_id' => $student->id,
            'agency_id' => null,
            'custom_agency_name' => 'Lembaga Kajian Daerah',
            'custom_agency_address' => 'Jl. Diponegoro No. 45',
        ]);
    }

    public function test_create_letter_request_validates_attachment_file_type_and_size(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);

        $invalidFile = UploadedFile::fake()->create('script.txt', 50, 'text/plain');
        $oversizeFile = UploadedFile::fake()->create('huge.pdf', 6000, 'application/pdf');

        Livewire::actingAs($student)
            ->test(CreateLetterRequest::class)
            ->set('form.letter_type_id', $letterType->id)
            ->set('form.course_or_activity', 'Observasi')
            ->set('form.planned_date', now()->addDays(5)->toDateString())
            ->set('form.purpose', 'Observasi kegiatan lapangan mahasiswa.')
            ->set('form.phone', '081234567890')
            ->set('form.agency_id', $agency->id)
            ->set('attachments', [$invalidFile, $oversizeFile])
            ->call('submit')
            ->assertHasErrors(['attachments.0', 'attachments.1']);

        $this->assertSame(0, LetterRequest::count());
    }

    public function test_mahasiswa_dashboard_displays_only_own_requests_with_separated_status_badges(): void
    {
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'PNG', 'name' => 'Surat Pengantar Magang', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Bappeda Kota', 'type' => 'Lembaga']);

        LetterRequest::create([
            'user_id' => $studentA->id,
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Magang Riset Mahasiswa A',
            'purpose' => 'Magang riset kebijakan.',
            'planned_date' => now()->addDays(5)->toDateString(),
            'status' => LetterStatus::PROCESSING,
            'receipt_status' => ReceiptStatus::RECEIVED,
            'response_status' => ResponseStatus::APPROVED,
        ]);

        LetterRequest::create([
            'user_id' => $studentB->id,
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Kegiatan Rahasia Mahasiswa B',
            'purpose' => 'Magang mahasiswa B.',
            'planned_date' => now()->addDays(5)->toDateString(),
            'status' => LetterStatus::SUBMITTED,
            'receipt_status' => ReceiptStatus::PENDING,
            'response_status' => ResponseStatus::PENDING,
        ]);

        Livewire::actingAs($studentA)
            ->test(MahasiswaDashboard::class)
            ->assertSee('Magang Riset Mahasiswa A')
            ->assertSee(LetterStatus::PROCESSING->label())
            ->assertSee(ReceiptStatus::RECEIVED->label())
            ->assertSee(ResponseStatus::APPROVED->label())
            ->assertDontSee('Kegiatan Rahasia Mahasiswa B');
    }

    public function test_mahasiswa_can_edit_only_own_request_when_revision_needed(): void
    {
        Storage::fake('supabase');

        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Kecamatan Sukamaju', 'type' => 'Kecamatan']);

        $workflow = app(LetterWorkflowService::class);

        $submittedLetter = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Awal',
            'purpose' => 'Observasi pelayanan kecamatan.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);

        $revisionLetter = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Revisi',
            'purpose' => 'Observasi layanan administrasi kependudukan.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ], [
            UploadedFile::fake()->create('draft-lama.pdf', 100, 'application/pdf'),
        ]);

        $revisionLetter = $workflow->transitionMainStatus(
            $revisionLetter,
            LetterStatus::REVISION_NEEDED,
            $admin,
            'Mohon perbaiki tujuan pengajuan dan unggah surat pengantar dosen.'
        );

        // Student A cannot edit a request that is NOT in revision_needed status
        $this->actingAs($studentA)
            ->get(route('mahasiswa.requests.edit', $submittedLetter))
            ->assertForbidden();

        // Student B cannot edit Student A's revision_needed request
        $this->actingAs($studentB)
            ->get(route('mahasiswa.requests.edit', $revisionLetter))
            ->assertForbidden();

        $oldAttachment = $revisionLetter->attachments->first();

        Livewire::actingAs($studentA)
            ->test(EditLetterRequest::class, ['letterRequest' => $revisionLetter])
            ->assertSee('Mohon perbaiki tujuan pengajuan dan unggah surat pengantar dosen.')
            ->set('form.course_or_activity', 'Observasi Kependudukan Terpadu')
            ->set('form.purpose', 'Observasi layanan terpadu kependudukan sesuai arahan dosen.')
            ->call('toggleRemoveAttachment', $oldAttachment->id)
            ->set('attachments', [UploadedFile::fake()->create('pengantar-dosen.pdf', 120, 'application/pdf')])
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('letters.show', $revisionLetter));

        $revisionLetter->refresh();

        $this->assertSame(LetterStatus::SUBMITTED, $revisionLetter->status);
        $this->assertNull($revisionLetter->revision_note);
        $this->assertSame('Observasi Kependudukan Terpadu', $revisionLetter->course_or_activity);
        $this->assertCount(1, $revisionLetter->attachments);
        $this->assertSame('pengantar-dosen.pdf', $revisionLetter->attachments->first()->file_name);
        Storage::disk('supabase')->assertMissing($oldAttachment->file_path);
    }

    public function test_shared_letter_detail_and_downloads_enforce_rbac_and_show_timeline(): void
    {
        Storage::fake('supabase');

        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $admin = User::factory()->admin()->create();
        $agencyA = Agency::create(['name' => 'Dinas A', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Dinas B', 'type' => 'Dinas']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $instansiB = User::factory()->instansi($agencyB)->create();
        $letterType = LetterType::create(['code' => 'WWN', 'name' => 'Surat Permohonan Wawancara', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);
        $letter = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agencyA->id,
            'course_or_activity' => 'Wawancara Dinas A',
            'group_members' => [['name' => 'Rekan Kelompok', 'nim' => '22011055']],
            'purpose' => 'Wawancara program pemberdayaan masyarakat.',
            'planned_date' => now()->addDays(9)->toDateString(),
        ], [
            UploadedFile::fake()->create('lampiran.pdf', 100, 'application/pdf'),
        ]);

        $attachment = $letter->attachments->first();

        // Owner student can view detail & download attachment
        $this->actingAs($studentA)
            ->get(route('letters.show', $letter))
            ->assertOk()
            ->assertSee('Wawancara Dinas A')
            ->assertSee('Rekan Kelompok')
            ->assertSee('lampiran.pdf')
            ->assertSee('Pengajuan surat baru dikirim oleh mahasiswa.');

        $this->actingAs($studentA)
            ->get(route('letters.attachments.download', [$letter, $attachment]))
            ->assertOk();

        // Other student is forbidden
        $this->actingAs($studentB)->get(route('letters.show', $letter))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.attachments.download', [$letter, $attachment]))->assertForbidden();

        // Target agency can view & download; other agency is forbidden
        $this->actingAs($instansiA)->get(route('letters.show', $letter))->assertOk();
        $this->actingAs($instansiA)->get(route('letters.attachments.download', [$letter, $attachment]))->assertOk();
        $this->actingAs($instansiB)->get(route('letters.show', $letter))->assertForbidden();
        $this->actingAs($instansiB)->get(route('letters.attachments.download', [$letter, $attachment]))->assertForbidden();

        // Admin can view, download, and cannot access mahasiswa create route
        $this->actingAs($admin)->get(route('letters.show', $letter))->assertOk();
        $this->actingAs($admin)->get(route('letters.attachments.download', [$letter, $attachment]))->assertOk();
        $this->actingAs($admin)->get(route('mahasiswa.requests.create'))->assertForbidden();
    }
}
