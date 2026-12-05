<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\AgencyManager;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\LetterTypeManager;
use App\Livewire\Auth\Login;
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

class AdminLetterManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_filters_by_status_prodi_letter_type_and_searches_by_nim_or_name(): void
    {
        $admin = User::factory()->admin()->create();
        $studentPublik = User::factory()->mahasiswa()->create([
            'name' => 'Alya Kusuma',
            'nim' => '22011001',
            'prodi' => 'Ilmu Administrasi Publik',
        ]);
        $studentKom = User::factory()->mahasiswa()->create([
            'name' => 'Bagas Pratama',
            'nim' => '22011099',
            'prodi' => 'Ilmu Komunikasi',
        ]);

        $obsType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $pnlType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);

        $workflow = app(LetterWorkflowService::class);

        $letterOne = $workflow->createRequest($studentPublik, [
            'letter_type_id' => $obsType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Pelayanan Publik',
            'purpose' => 'Observasi layanan publik mahasiswa administrasi.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);

        $letterTwo = $workflow->createRequest($studentKom, [
            'letter_type_id' => $pnlType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Penelitian Media Massa',
            'purpose' => 'Penelitian tugas akhir ilmu komunikasi.',
            'planned_date' => now()->addDays(10)->toDateString(),
        ]);
        $workflow->approveForProcessing($letterTwo, $admin);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->assertSee('Alya Kusuma')
            ->assertSee('Bagas Pratama')
            // Filter by status
            ->set('statusFilter', LetterStatus::PROCESSING->value)
            ->assertSee('Bagas Pratama')
            ->assertDontSee('Alya Kusuma')
            // Reset and filter by prodi
            ->call('resetFilters')
            ->set('prodiFilter', 'Ilmu Administrasi Publik')
            ->assertSee('Alya Kusuma')
            ->assertDontSee('Bagas Pratama')
            // Reset and filter by letter type
            ->call('resetFilters')
            ->set('letterTypeFilter', (string) $pnlType->id)
            ->assertSee('Penelitian Media Massa')
            ->assertDontSee('Observasi Pelayanan Publik')
            // Search by NIM
            ->call('resetFilters')
            ->set('search', '22011001')
            ->assertSee('Alya Kusuma')
            ->assertDontSee('Bagas Pratama')
            // Search by Name
            ->set('search', 'Bagas')
            ->assertSee('Bagas Pratama')
            ->assertDontSee('Alya Kusuma');
    }

    public function test_admin_can_approve_request_for_processing_and_writes_audit_log(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);

        $letter = app(LetterWorkflowService::class)->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Perencanaan',
            'purpose' => 'Observasi perencanaan pembangunan daerah.',
            'planned_date' => now()->addDays(7)->toDateString(),
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->assertSet('showVerifyModal', true)
            ->set('verifyNote', 'Berkas lengkap, siap dibuatkan surat.')
            ->call('approveVerification')
            ->assertHasNoErrors()
            ->assertSet('showVerifyModal', false);

        $letter->refresh();

        $this->assertSame(LetterStatus::PROCESSING, $letter->status);
        $this->assertNull($letter->revision_note);
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $admin->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::SUBMITTED->value,
            'new_status' => LetterStatus::PROCESSING->value,
            'note' => 'Berkas lengkap, siap dibuatkan surat.',
        ]);
    }

    public function test_admin_must_provide_revision_note_when_returning_request_for_revision(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);

        $letter = app(LetterWorkflowService::class)->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Penelitian Sosial',
            'purpose' => 'Pengambilan data wawancara sosial.',
            'planned_date' => now()->addDays(7)->toDateString(),
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->set('revisionNote', '   ')
            ->call('submitRevision')
            ->assertHasErrors(['revisionNote']);

        $this->assertSame(LetterStatus::SUBMITTED, $letter->fresh()->status);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->set('revisionNote', 'Mohon lengkapi surat pengantar dari dosen pembimbing.')
            ->call('submitRevision')
            ->assertHasNoErrors()
            ->assertSet('showVerifyModal', false);

        $letter->refresh();

        $this->assertSame(LetterStatus::REVISION_NEEDED, $letter->status);
        $this->assertSame('Mohon lengkapi surat pengantar dari dosen pembimbing.', $letter->revision_note);
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $admin->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::SUBMITTED->value,
            'new_status' => LetterStatus::REVISION_NEEDED->value,
        ]);
    }

    public function test_admin_can_issue_letter_number_and_upload_official_pdf_to_issued_letters_folder(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Kecamatan Sukamaju', 'type' => 'Kecamatan']);

        $workflow = app(LetterWorkflowService::class);
        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Pelayanan',
            'purpose' => 'Observasi pelayanan administrasi kependudukan.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ]);
        $letter = $workflow->approveForProcessing($letter, $admin);

        // Step 1: Move to awaiting_signature with letter number only
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openIssueModal', $letter->id)
            ->set('letterNumber', '105/UN25.1.2/KM/2026')
            ->set('issueTargetStatus', LetterStatus::AWAITING_SIGNATURE->value)
            ->call('submitIssue')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::AWAITING_SIGNATURE, $letter->status);
        $this->assertSame('105/UN25.1.2/KM/2026', $letter->letter_number);
        $this->assertNull($letter->issued_file_path);

        // Step 2: Moving to ready_to_send without PDF fails validation
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openIssueModal', $letter->id)
            ->set('issueTargetStatus', LetterStatus::READY_TO_SEND->value)
            ->call('submitIssue')
            ->assertHasErrors(['issuedPdf']);

        // Step 3: Upload PDF and mark ready_to_send
        $pdf = UploadedFile::fake()->create('surat-resmi-ttd.pdf', 300, 'application/pdf');

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openIssueModal', $letter->id)
            ->set('letterNumber', '105/UN25.1.2/KM/2026')
            ->set('issueTargetStatus', LetterStatus::READY_TO_SEND->value)
            ->set('issuedPdf', $pdf)
            ->set('issueNote', 'Sudah ditandatangani Dekan.')
            ->call('submitIssue')
            ->assertHasNoErrors()
            ->assertSet('showIssueModal', false);

        $letter->refresh();
        $this->assertSame(LetterStatus::READY_TO_SEND, $letter->status);
        $this->assertNotNull($letter->issued_file_path);
        $this->assertStringStartsWith("issued-letters/{$letter->id}/", $letter->issued_file_path);
        Storage::disk('supabase')->assertExists($letter->issued_file_path);

        $this->actingAs($admin)
            ->get(route('letters.documents.download', [$letter, 'issued']))
            ->assertOk();
    }

    public function test_admin_can_record_dispatch_to_registered_agency_with_sent_at_and_update_status_to_sent(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Dinas Pariwisata', 'type' => 'Dinas']);

        $workflow = app(LetterWorkflowService::class);
        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'Dinas Pariwisata Daerah',
            'custom_agency_address' => 'Jl. Wisata No. 10',
            'course_or_activity' => 'Penelitian Pariwisata',
            'purpose' => 'Penelitian kebijakan pariwisata daerah.',
            'planned_date' => now()->addDays(8)->toDateString(),
        ]);
        $letter = $workflow->approveForProcessing($letter, $admin);
        $letter = $workflow->issueLetter(
            letterRequest: $letter,
            admin: $admin,
            letterNumber: '200/UN25.1.2/KM/2026',
            targetStatus: LetterStatus::READY_TO_SEND,
            issuedPdf: UploadedFile::fake()->create('resmi.pdf', 200, 'application/pdf')
        );

        $sentAtInput = '2026-12-05T14:30';

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openSendModal', $letter->id)
            ->assertSee('Dinas Pariwisata Daerah')
            ->set('sendAgencyId', $agency->id)
            ->set('sendAt', $sentAtInput)
            ->set('sendNote', 'Dikirim via portal dan kurir.')
            ->call('submitSend')
            ->assertHasNoErrors()
            ->assertSet('showSendModal', false);

        $letter->refresh();

        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame($agency->id, $letter->agency_id);
        $this->assertSame('2026-12-05 14:30', $letter->sent_at?->format('Y-m-d H:i'));
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $admin->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::READY_TO_SEND->value,
            'new_status' => LetterStatus::SENT->value,
            'note' => 'Dikirim via portal dan kurir.',
        ]);
    }

    public function test_admin_agency_manager_crud_and_creates_instansi_login_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.agencies'))
            ->assertOk();

        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('openCreateAgencyModal')
            ->set('name', 'Dinas Pendidikan Kota')
            ->set('type', 'Dinas')
            ->set('email', 'disdik@kota.go.id')
            ->set('phone', '021-5550999')
            ->set('address', 'Jl. Pendidikan No. 5')
            ->call('saveAgency')
            ->assertHasNoErrors();

        $agency = Agency::where('name', 'Dinas Pendidikan Kota')->firstOrFail();

        // Update agency
        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('openEditAgencyModal', $agency->id)
            ->set('phone', '021-5550888')
            ->call('saveAgency')
            ->assertHasNoErrors();

        $this->assertSame('021-5550888', $agency->fresh()->phone);

        // Create instansi login account
        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('openAccountModal', $agency->id)
            ->set('accountName', 'Operator Disdik')
            ->set('accountEmail', 'operator@disdik.go.id')
            ->set('accountPhone', '081299001122')
            ->set('accountPassword', 'rahasia123')
            ->call('createAccount')
            ->assertHasNoErrors();

        $instansiUser = User::where('email', 'operator@disdik.go.id')->firstOrFail();
        $this->assertSame(UserRole::INSTANSI, $instansiUser->role);
        $this->assertSame($agency->id, $instansiUser->agency_id);

        // Guard: deleting agency with linked login account is blocked
        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('deleteAgency', $agency->id);

        $this->assertDatabaseHas('agencies', ['id' => $agency->id]);

        // Deleting account then agency succeeds
        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('deleteAccount', $instansiUser->id)
            ->call('deleteAgency', $agency->id);

        $this->assertDatabaseMissing('agencies', ['id' => $agency->id]);

        // Recreate & verify the created instansi account can actually login
        $agencyTwo = Agency::create(['name' => 'Desa Maju', 'type' => 'Desa']);
        Livewire::actingAs($admin)
            ->test(AgencyManager::class)
            ->call('openAccountModal', $agencyTwo->id)
            ->set('accountName', 'Operator Desa Maju')
            ->set('accountEmail', 'desa@maju.id')
            ->set('accountPassword', 'password123')
            ->call('createAccount')
            ->assertHasNoErrors();

        auth()->logout();

        Livewire::test(Login::class)
            ->set('identifier', 'desa@maju.id')
            ->set('password', 'password123')
            ->call('authenticate')
            ->assertRedirect(route('instansi.dashboard'));
    }

    public function test_admin_letter_type_manager_crud_toggle_and_delete_guard(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();

        $this->actingAs($admin)
            ->get(route('admin.letter-types'))
            ->assertOk();

        Livewire::actingAs($admin)
            ->test(LetterTypeManager::class)
            ->call('openCreateModal')
            ->set('name', 'Surat Pengantar Magang')
            ->set('code', 'mag')
            ->set('description', 'Untuk mahasiswa magang instansi.')
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $letterType = LetterType::where('code', 'MAG')->firstOrFail();
        $this->assertTrue($letterType->is_active);

        // Toggle inactive & edit
        Livewire::actingAs($admin)
            ->test(LetterTypeManager::class)
            ->call('toggleActive', $letterType->id)
            ->call('openEditModal', $letterType->id)
            ->set('name', 'Surat Pengantar Magang MBKM')
            ->call('save')
            ->assertHasNoErrors();

        $letterType->refresh();
        $this->assertFalse($letterType->is_active);
        $this->assertSame('Surat Pengantar Magang MBKM', $letterType->name);

        // Attach to a letter request -> delete must be blocked
        LetterRequest::create([
            'user_id' => $student->id,
            'letter_type_id' => $letterType->id,
            'custom_agency_name' => 'PT Maju',
            'course_or_activity' => 'Magang',
            'purpose' => 'Magang semester 7.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);

        Livewire::actingAs($admin)
            ->test(LetterTypeManager::class)
            ->call('deleteLetterType', $letterType->id);

        $this->assertDatabaseHas('letter_types', ['id' => $letterType->id]);

        // Unused letter type can be deleted
        $unusedType = LetterType::create(['code' => 'TMP', 'name' => 'Sementara', 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(LetterTypeManager::class)
            ->call('deleteLetterType', $unusedType->id);

        $this->assertDatabaseMissing('letter_types', ['id' => $unusedType->id]);
    }

    public function test_non_admin_cannot_access_admin_managers_or_trigger_admin_actions(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Observasi', 'is_active' => true]);

        $letter = app(LetterWorkflowService::class)->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi',
            'purpose' => 'Observasi lapangan.',
            'planned_date' => now()->addDays(4)->toDateString(),
        ]);

        $this->actingAs($student)->get(route('admin.agencies'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.letter-types'))->assertForbidden();
        $this->actingAs($instansi)->get(route('admin.agencies'))->assertForbidden();
        $this->actingAs($instansi)->get(route('admin.letter-types'))->assertForbidden();

        Livewire::actingAs($student)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->assertForbidden();
    }
}
