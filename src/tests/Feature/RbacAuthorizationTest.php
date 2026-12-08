<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Instansi\Dashboard as InstansiDashboard;
use App\Livewire\Mahasiswa\CreateLetterRequest;
use App\Livewire\Mahasiswa\EditLetterRequest;
use App\Livewire\Shared\LetterDetail;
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

class RbacAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function seedSentLetter(
        User $admin,
        User $student,
        Agency $agency,
        LetterType $letterType,
        string $letterNumber
    ): LetterRequest {
        $workflow = app(LetterWorkflowService::class);

        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => "Kegiatan {$letterNumber}",
            'purpose' => "Permohonan resmi {$letterNumber}.",
            'planned_date' => now()->addDays(7)->toDateString(),
        ], [
            UploadedFile::fake()->create('lampiran-pendukung.pdf', 120, 'application/pdf'),
        ]);

        $letter = $workflow->approveForProcessing($letter, $admin);
        $letter = $workflow->issueLetter(
            letterRequest: $letter,
            admin: $admin,
            letterNumber: $letterNumber,
            targetStatus: LetterStatus::READY_TO_SEND,
            issuedPdf: UploadedFile::fake()->create('surat-resmi.pdf', 180, 'application/pdf')
        );

        return $workflow->sendLetter($letter, $admin, $agency->id);
    }

    public function test_guest_is_redirected_to_login_from_all_protected_routes_and_downloads(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $letter = $this->seedSentLetter($admin, $student, $agency, $letterType, '001/UN25/KM/2026');
        $attachment = $letter->attachments->firstOrFail();

        $protectedUrls = [
            route('dashboard'),
            route('admin.dashboard'),
            route('admin.users'),
            route('admin.agencies'),
            route('admin.letter-types'),
            route('admin.archives'),
            route('mahasiswa.dashboard'),
            route('mahasiswa.requests.create'),
            route('mahasiswa.requests.edit', $letter),
            route('instansi.dashboard'),
            route('letters.show', $letter),
            route('letters.attachments.download', [$letter, $attachment]),
            route('letters.documents.download', [$letter, 'issued']),
            route('letters.documents.preview', [$letter, 'issued']),
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_mahasiswa_cannot_access_other_students_letters_attachments_documents_or_edit_pages(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);

        $sentLetterA = $this->seedSentLetter($admin, $studentA, $agency, $letterType, '010/UN25/KM/2026');
        $workflow->submitAgencyResponse(
            $sentLetterA,
            $instansi,
            ResponseStatus::APPROVED,
            'Disetujui.',
            UploadedFile::fake()->create('balasan.pdf', 120, 'application/pdf')
        );
        $attachmentA = $sentLetterA->attachments->firstOrFail();

        $revisionLetterA = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Revisi Milik A',
            'purpose' => 'Observasi untuk keperluan tugas akhir mahasiswa A.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);
        $revisionLetterA = $workflow->returnForRevision($revisionLetterA, $admin, 'Lengkapi proposal.');

        // Student A can view own letter and files
        $this->actingAs($studentA)->get(route('letters.show', $sentLetterA))->assertOk();
        $this->actingAs($studentA)->get(route('letters.attachments.download', [$sentLetterA, $attachmentA]))->assertOk();
        $this->actingAs($studentA)->get(route('letters.documents.download', [$sentLetterA, 'issued']))->assertOk();
        $this->actingAs($studentA)->get(route('letters.documents.preview', [$sentLetterA, 'issued']))->assertOk();
        $this->actingAs($studentA)->get(route('letters.documents.download', [$sentLetterA, 'response']))->assertOk();
        $this->actingAs($studentA)->get(route('letters.documents.preview', [$sentLetterA, 'response']))->assertOk();

        // Student B is blocked from every route & Livewire component for Student A's letters
        $this->actingAs($studentB)->get(route('letters.show', $sentLetterA))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.attachments.download', [$sentLetterA, $attachmentA]))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.documents.download', [$sentLetterA, 'issued']))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.documents.preview', [$sentLetterA, 'issued']))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.documents.download', [$sentLetterA, 'response']))->assertForbidden();
        $this->actingAs($studentB)->get(route('letters.documents.preview', [$sentLetterA, 'response']))->assertForbidden();
        $this->actingAs($studentB)->get(route('mahasiswa.requests.edit', $revisionLetterA))->assertForbidden();

        Livewire::actingAs($studentB)
            ->test(LetterDetail::class, ['letterRequest' => $sentLetterA])
            ->assertForbidden();

        Livewire::actingAs($studentB)
            ->test(EditLetterRequest::class, ['letterRequest' => $revisionLetterA])
            ->assertForbidden();
    }

    public function test_instansi_cannot_access_other_agency_letters_documents_or_actions(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agencyA = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Dinas Pendidikan', 'type' => 'Dinas']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $instansiB = User::factory()->instansi($agencyB)->create();
        $instansiWithoutAgency = User::factory()->instansi()->create(['agency_id' => null]);
        $letterType = LetterType::create(['code' => 'PNG', 'name' => 'Surat Pengantar Magang', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);
        $letterForA = $this->seedSentLetter($admin, $student, $agencyA, $letterType, '020/UN25/KM/2026');
        $workflow->submitAgencyResponse(
            $letterForA,
            $instansiA,
            ResponseStatus::IN_PROGRESS,
            'Sedang ditinjau kepala dinas.',
            UploadedFile::fake()->create('tanda-terima.pdf', 100, 'application/pdf')
        );
        $attachmentA = $letterForA->attachments->firstOrFail();

        $manualAgencyLetter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Lembaga Swadaya Mandiri',
            'custom_agency_address' => 'Jl. Merdeka 88',
            'course_or_activity' => 'Observasi Mandiri',
            'purpose' => 'Observasi lembaga independen.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ]);

        // Agency B and unlinked instansi cannot view or download Agency A's letter or manual-agency letter
        foreach ([$instansiB, $instansiWithoutAgency] as $unauthorizedInstansi) {
            $this->actingAs($unauthorizedInstansi)->get(route('letters.show', $letterForA))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.attachments.download', [$letterForA, $attachmentA]))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.documents.download', [$letterForA, 'issued']))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.documents.preview', [$letterForA, 'issued']))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.documents.download', [$letterForA, 'response']))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.documents.preview', [$letterForA, 'response']))->assertForbidden();
            $this->actingAs($unauthorizedInstansi)->get(route('letters.show', $manualAgencyLetter))->assertForbidden();

            Livewire::actingAs($unauthorizedInstansi)
                ->test(InstansiDashboard::class)
                ->assertDontSee('020/UN25/KM/2026')
                ->call('openReceiptModal', $letterForA->id)
                ->assertForbidden();

            Livewire::actingAs($unauthorizedInstansi)
                ->test(InstansiDashboard::class)
                ->call('openResponseModal', $letterForA->id)
                ->assertForbidden();
        }

        // Cross-role isolation: instansi cannot access mahasiswa or admin routes/components
        $this->actingAs($instansiA)->get(route('mahasiswa.dashboard'))->assertForbidden();
        $this->actingAs($instansiA)->get(route('mahasiswa.requests.create'))->assertForbidden();
        $this->actingAs($instansiA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($instansiA)->get(route('admin.archives'))->assertForbidden();
    }

    public function test_mahasiswa_and_instansi_cannot_trigger_each_others_or_admin_livewire_actions(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Kecamatan Patrang', 'type' => 'Kecamatan']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);

        $letter = $this->seedSentLetter($admin, $student, $agency, $letterType, '030/UN25/KM/2026');

        // Mahasiswa cannot trigger Admin or Instansi Livewire actions
        foreach (['openVerifyModal', 'openIssueModal', 'openSendModal', 'openArchiveModal'] as $adminAction) {
            Livewire::actingAs($student)
                ->test(AdminDashboard::class)
                ->call($adminAction, $letter->id)
                ->assertForbidden();
        }

        Livewire::actingAs($student)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->assertForbidden();

        Livewire::actingAs($student)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->assertForbidden();

        // Instansi cannot trigger Admin Livewire actions or Mahasiswa CreateLetterRequest
        foreach (['openVerifyModal', 'openIssueModal', 'openSendModal', 'openArchiveModal'] as $adminAction) {
            Livewire::actingAs($instansi)
                ->test(AdminDashboard::class)
                ->call($adminAction, $letter->id)
                ->assertForbidden();
        }

        Livewire::actingAs($instansi)
            ->test(CreateLetterRequest::class)
            ->assertForbidden();

        // Admin cannot confirm receipt or submit agency response
        Livewire::actingAs($admin)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->assertForbidden();

        Livewire::actingAs($admin)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->assertForbidden();

        // Ensure statuses remain untouched after all unauthorized attempts
        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::PENDING, $letter->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letter->response_status);
    }

    public function test_attachment_route_rejects_mismatched_letter_request_id(): void
    {
        Storage::fake('supabase');

        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Observasi', 'is_active' => true]);
        $workflow = app(LetterWorkflowService::class);

        $letterOne = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Instansi Satu',
            'course_or_activity' => 'Kegiatan Satu',
            'purpose' => 'Tujuan satu.',
            'planned_date' => now()->addDays(4)->toDateString(),
        ], [
            UploadedFile::fake()->create('file-satu.pdf', 100, 'application/pdf'),
        ]);

        $letterTwo = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Instansi Dua',
            'course_or_activity' => 'Kegiatan Dua',
            'purpose' => 'Tujuan dua.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);

        $attachmentOfOne = $letterOne->attachments->firstOrFail();

        $this->actingAs($student)
            ->get(route('letters.attachments.download', [$letterTwo, $attachmentOfOne]))
            ->assertNotFound();
    }
}
