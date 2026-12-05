<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Livewire\Admin\ArchiveIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Shared\NotificationBell;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\User;
use App\Notifications\LetterWorkflowNotification;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationAndArchiveTest extends TestCase
{
    use RefreshDatabase;

    private function createAndSendLetter(
        User $admin,
        User $student,
        Agency $agency,
        LetterType $letterType,
        string $letterNumber,
        string $courseOrActivity
    ): LetterRequest {
        $workflow = app(LetterWorkflowService::class);

        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => $courseOrActivity,
            'purpose' => "Permohonan {$courseOrActivity}.",
            'planned_date' => now()->addDays(7)->toDateString(),
        ]);

        $letter = $workflow->approveForProcessing($letter, $admin);
        $letter = $workflow->issueLetter(
            letterRequest: $letter,
            admin: $admin,
            letterNumber: $letterNumber,
            targetStatus: LetterStatus::READY_TO_SEND,
            issuedPdf: UploadedFile::fake()->create('surat-resmi.pdf', 200, 'application/pdf')
        );

        return $workflow->sendLetter($letter, $admin, $agency->id);
    }

    public function test_important_workflow_events_create_database_notifications_for_target_roles(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create(['name' => 'Siti Nurhaliza', 'nim' => '22011077']);
        $agencyA = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Dinas Kesehatan', 'type' => 'Dinas']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $instansiB = User::factory()->instansi($agencyB)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);

        // 1. Student submits request -> Admin notified
        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agencyA->id,
            'course_or_activity' => 'Observasi Pelayanan Publik',
            'purpose' => 'Observasi pelayanan sosial masyarakat.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);

        $this->assertSame(1, $admin->fresh()->notifications()->count());
        $this->assertSame(
            LetterWorkflowNotification::EVENT_SUBMITTED,
            $admin->fresh()->notifications()->first()->data['event']
        );
        $this->assertSame(0, $student->fresh()->notifications()->count());
        $this->assertSame(0, $instansiA->fresh()->notifications()->count());

        // 2. Admin requests revision -> Student notified
        $letter = $workflow->returnForRevision($letter, $admin, 'Mohon unggah proposal kegiatan.');
        $studentNotif = $student->fresh()->notifications()->first();
        $this->assertNotNull($studentNotif);
        $this->assertSame(LetterWorkflowNotification::EVENT_REVISION_NEEDED, $studentNotif->data['event']);
        $this->assertStringContainsString('Mohon unggah proposal kegiatan.', $studentNotif->data['message']);

        // 3. Student resubmits -> Admin receives resubmitted notification
        $letter = $workflow->reviseRequest($letter, $student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agencyA->id,
            'course_or_activity' => 'Observasi Pelayanan Publik Revisi',
            'purpose' => 'Observasi pelayanan sosial masyarakat dengan proposal.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ]);

        $this->assertSame(2, $admin->fresh()->notifications()->count());
        $this->assertTrue(
            $admin->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_RESUBMITTED)->exists()
        );

        // 4. Admin approves, issues, and sends letter -> Student & Instansi A notified, Instansi B untouched
        $letter = $workflow->approveForProcessing($letter, $admin);
        $letter = $workflow->issueLetter(
            letterRequest: $letter,
            admin: $admin,
            letterNumber: '500/UN25/KM/2026',
            targetStatus: LetterStatus::READY_TO_SEND,
            issuedPdf: UploadedFile::fake()->create('surat.pdf', 150, 'application/pdf')
        );
        $letter = $workflow->sendLetter($letter, $admin, $agencyA->id);

        $this->assertSame(1, $instansiA->fresh()->notifications()->count());
        $this->assertSame(
            LetterWorkflowNotification::EVENT_SENT_TO_AGENCY,
            $instansiA->fresh()->notifications()->first()->data['event']
        );
        $this->assertSame(0, $instansiB->fresh()->notifications()->count());
        $this->assertTrue(
            $student->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_SENT_TO_AGENCY)->exists()
        );

        // 5. Instansi confirms receipt -> Student & Admin notified
        $letter = $workflow->confirmReceipt($letter, $instansiA, ReceiptStatus::RECEIVED);
        $this->assertTrue(
            $admin->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_RECEIPT_CONFIRMED)->exists()
        );
        $this->assertTrue(
            $student->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_RECEIPT_CONFIRMED)->exists()
        );

        // 6. Instansi responds -> Student & Admin notified
        $letter = $workflow->submitAgencyResponse($letter, $instansiA, ResponseStatus::APPROVED, 'Silakan laksanakan observasi.');
        $this->assertTrue(
            $admin->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_AGENCY_RESPONDED)->exists()
        );
        $this->assertTrue(
            $student->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_AGENCY_RESPONDED)->exists()
        );

        // 7. Admin archives letter -> Student notified
        $workflow->archiveLetter($letter, $admin);
        $this->assertTrue(
            $student->fresh()->notifications()->where('data->event', LetterWorkflowNotification::EVENT_ARCHIVED)->exists()
        );
    }

    public function test_notification_bell_displays_unread_count_marks_as_read_and_isolates_users(): void
    {
        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->mahasiswa()->create(['name' => 'Student Alpha', 'nim' => '22011001']);
        $studentB = User::factory()->mahasiswa()->create(['name' => 'Student Beta', 'nim' => '22011002']);
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);

        $letterA = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Penelitian Alpha',
            'purpose' => 'Penelitian Alpha.',
            'planned_date' => now()->addDays(4)->toDateString(),
        ]);
        $workflow->returnForRevision($letterA, $admin, 'Perbaiki judul penelitian Alpha.');

        $letterB = $workflow->createRequest($studentB, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Penelitian Beta',
            'purpose' => 'Penelitian Beta.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);
        $workflow->returnForRevision($letterB, $admin, 'Perbaiki judul penelitian Beta.');

        $notifA = $studentA->fresh()->notifications()->firstOrFail();
        $notifB = $studentB->fresh()->notifications()->firstOrFail();

        // Navbar renders NotificationBell for authenticated user
        $this->actingAs($studentA)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSeeLivewire(NotificationBell::class);

        // Student A only sees Student A notifications
        Livewire::actingAs($studentA)
            ->test(NotificationBell::class)
            ->assertSee('Perbaiki judul penelitian Alpha.')
            ->assertDontSee('Perbaiki judul penelitian Beta.')
            ->assertViewHas('unreadCount', 1)
            ->call('openNotification', $notifA->id)
            ->assertRedirect(route('letters.show', $letterA));

        $this->assertNotNull($notifA->fresh()->read_at);
        $this->assertNull($notifB->fresh()->read_at);

        // Student A cannot mark Student B's notification as read
        Livewire::actingAs($studentA)
            ->test(NotificationBell::class)
            ->call('markAsRead', $notifB->id)
            ->assertNotFound();

        $this->assertNull($notifB->fresh()->read_at);
    }

    public function test_notification_bell_mark_all_as_read_only_affects_current_user(): void
    {
        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Observasi', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);

        $letterA = $workflow->createRequest($studentA, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Kegiatan A',
            'purpose' => 'Tujuan A.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);
        $workflow->approveForProcessing($letterA, $admin);

        $letterB = $workflow->createRequest($studentB, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Kegiatan B',
            'purpose' => 'Tujuan B.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);
        $workflow->approveForProcessing($letterB, $admin);

        Livewire::actingAs($studentA)
            ->test(NotificationBell::class)
            ->assertViewHas('unreadCount', 1)
            ->call('markAllAsRead')
            ->assertViewHas('unreadCount', 0);

        $this->assertSame(0, $studentA->fresh()->unreadNotifications()->count());
        $this->assertSame(1, $studentB->fresh()->unreadNotifications()->count());
    }

    public function test_admin_can_archive_sent_letter_from_dashboard_and_non_admin_is_forbidden(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Kecamatan Patrang', 'type' => 'Kecamatan']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);

        $letter = $this->createAndSendLetter(
            $admin,
            $student,
            $agency,
            $letterType,
            '601/UN25/KM/2026',
            'Observasi Kecamatan Patrang'
        );

        // Non-admin cannot invoke archive modal
        Livewire::actingAs($student)
            ->test(AdminDashboard::class)
            ->call('openArchiveModal', $letter->id)
            ->assertForbidden();

        Livewire::actingAs($instansi)
            ->test(AdminDashboard::class)
            ->call('openArchiveModal', $letter->id)
            ->assertForbidden();

        // Admin archives sent letter
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openArchiveModal', $letter->id)
            ->assertSet('showArchiveModal', true)
            ->set('archiveNote', 'Seluruh berkas dan balasan telah lengkap.')
            ->call('submitArchive')
            ->assertHasNoErrors()
            ->assertSet('showArchiveModal', false);

        $letter->refresh();

        $this->assertSame(LetterStatus::ARCHIVED, $letter->status);
        $this->assertNotNull($letter->archived_at);
        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $admin->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_MAIN,
            'old_status' => LetterStatus::SENT->value,
            'new_status' => LetterStatus::ARCHIVED->value,
            'note' => 'Seluruh berkas dan balasan telah lengkap.',
        ]);
    }

    public function test_admin_archive_index_lists_only_archived_letters_and_supports_filters_and_rbac(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create(['name' => 'Dewi Lestari', 'nim' => '22011088']);
        $agencyA = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $obsType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $pnlType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        // RBAC guard on /admin/arsip
        $this->actingAs($student)->get(route('admin.archives'))->assertForbidden();
        $this->actingAs($instansiA)->get(route('admin.archives'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.archives'))->assertOk();

        $workflow = app(LetterWorkflowService::class);

        // Archived letter 1 (older date, Agency A, OBS)
        $archivedOne = $this->createAndSendLetter($admin, $student, $agencyA, $obsType, '111/UN25/KM/2026', 'Observasi Kesejahteraan');
        $workflow->confirmReceipt($archivedOne, $instansiA, ReceiptStatus::RECEIVED);
        $workflow->submitAgencyResponse(
            $archivedOne,
            $instansiA,
            ResponseStatus::APPROVED,
            'Disetujui.',
            UploadedFile::fake()->create('balasan-1.pdf', 120, 'application/pdf')
        );
        $archivedOne = $workflow->archiveLetter($archivedOne, $admin, 'Arsip pertama.');
        $archivedOne->forceFill(['archived_at' => '2026-11-10 10:00:00'])->save();

        // Archived letter 2 (newer date, Agency B, PNL)
        $archivedTwo = $this->createAndSendLetter($admin, $student, $agencyB, $pnlType, '222/UN25/KM/2026', 'Penelitian Perencanaan');
        $archivedTwo = $workflow->archiveLetter($archivedTwo, $admin, 'Arsip kedua.');
        $archivedTwo->forceFill(['archived_at' => '2026-12-01 14:00:00'])->save();

        // Non-archived sent letter (must NOT appear in ArchiveIndex)
        $this->createAndSendLetter($admin, $student, $agencyA, $obsType, '333/UN25/KM/2026', 'Observasi Belum Arsip');

        Livewire::actingAs($admin)
            ->test(ArchiveIndex::class)
            ->assertSee('111/UN25/KM/2026')
            ->assertSee('222/UN25/KM/2026')
            ->assertDontSee('333/UN25/KM/2026')
            // Filter by agency
            ->set('agencyFilter', (string) $agencyA->id)
            ->assertSee('111/UN25/KM/2026')
            ->assertDontSee('222/UN25/KM/2026')
            // Reset & filter by letter type
            ->call('resetFilters')
            ->set('letterTypeFilter', (string) $pnlType->id)
            ->assertSee('222/UN25/KM/2026')
            ->assertDontSee('111/UN25/KM/2026')
            // Reset & filter by date range
            ->call('resetFilters')
            ->set('dateFrom', '2026-11-01')
            ->set('dateTo', '2026-11-15')
            ->assertSee('111/UN25/KM/2026')
            ->assertDontSee('222/UN25/KM/2026')
            // Reset & search by letter number
            ->call('resetFilters')
            ->set('search', '222/UN25')
            ->assertSee('222/UN25/KM/2026')
            ->assertDontSee('111/UN25/KM/2026');
    }
}
