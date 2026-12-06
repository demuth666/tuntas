<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Livewire\Admin\ArchiveIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Instansi\Dashboard as InstansiDashboard;
use App\Livewire\Mahasiswa\CreateLetterRequest;
use App\Livewire\Mahasiswa\EditLetterRequest;
use App\Livewire\Shared\LetterDetail;
use App\Models\Agency;
use App\Models\LetterRequest;
use App\Models\LetterStatusLog;
use App\Models\LetterType;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Livewire\Livewire;
use Tests\TestCase;

class EndToEndWorkflowAndAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_end_to_end_lifecycle_records_complete_audit_trail_and_keeps_statuses_separated(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create(['name' => 'Admin Akademik']);
        $student = User::factory()->mahasiswa()->create([
            'name' => 'Nadia Putri',
            'nim' => '22011044',
            'phone' => '081200001111',
        ]);
        $agency = Agency::create([
            'name' => 'Dinas Sosial Kabupaten',
            'type' => 'Dinas',
            'address' => 'Jl. Sudirman No. 12',
        ]);
        $instansi = User::factory()->instansi($agency)->create(['name' => 'Operator Dinsos']);
        $letterType = LetterType::create([
            'code' => 'PNL',
            'name' => 'Surat Izin Penelitian',
            'is_active' => true,
        ]);

        // 1. Mahasiswa submits new letter request
        Livewire::actingAs($student)
            ->test(CreateLetterRequest::class)
            ->set('form.letter_type_id', $letterType->id)
            ->set('form.course_or_activity', 'Penelitian Skripsi Kebijakan Sosial')
            ->set('form.planned_date', now()->addDays(10)->toDateString())
            ->set('form.purpose', 'Pengambilan data wawancara dan observasi program sosial.')
            ->set('form.phone', '081200002222')
            ->set('form.agency_id', $agency->id)
            ->set('attachments', [UploadedFile::fake()->create('proposal-awal.pdf', 150, 'application/pdf')])
            ->call('submit')
            ->assertHasNoErrors();

        $letter = LetterRequest::firstOrFail();
        $this->assertSame(LetterStatus::SUBMITTED, $letter->status);
        $this->assertSame(ReceiptStatus::PENDING, $letter->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letter->response_status);

        // 2. Admin marks verifying
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->call('markVerifying')
            ->assertHasNoErrors();

        $this->assertSame(LetterStatus::VERIFYING, $letter->fresh()->status);

        // 3. Admin returns request for revision with mandatory note
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->set('revisionNote', 'Mohon sertakan lembar persetujuan dosen pembimbing.')
            ->call('submitRevision')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::REVISION_NEEDED, $letter->status);
        $this->assertSame('Mohon sertakan lembar persetujuan dosen pembimbing.', $letter->revision_note);

        // 4. Mahasiswa revises and resubmits
        Livewire::actingAs($student)
            ->test(EditLetterRequest::class, ['letterRequest' => $letter])
            ->set('form.purpose', 'Pengambilan data wawancara dan observasi program sosial (proposal terlampir).')
            ->set('attachments', [UploadedFile::fake()->create('persetujuan-dospem.pdf', 180, 'application/pdf')])
            ->call('submit')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SUBMITTED, $letter->status);
        $this->assertNull($letter->revision_note);

        // 5. Admin approves for processing
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openVerifyModal', $letter->id)
            ->set('verifyNote', 'Berkas revisi sudah lengkap.')
            ->call('approveVerification')
            ->assertHasNoErrors();

        $this->assertSame(LetterStatus::PROCESSING, $letter->fresh()->status);

        // 6. Admin assigns official letter number (awaiting_signature)
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openIssueModal', $letter->id)
            ->set('letterNumber', '777/UN25.1.2/KM/2026')
            ->set('issueTargetStatus', LetterStatus::AWAITING_SIGNATURE->value)
            ->set('issueNote', 'Menunggu tanda tangan Wakil Dekan.')
            ->call('submitIssue')
            ->assertHasNoErrors();

        $this->assertSame(LetterStatus::AWAITING_SIGNATURE, $letter->fresh()->status);

        // 7. Admin uploads signed PDF (ready_to_send)
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openIssueModal', $letter->id)
            ->set('letterNumber', '777/UN25.1.2/KM/2026')
            ->set('issueTargetStatus', LetterStatus::READY_TO_SEND->value)
            ->set('issuedPdf', UploadedFile::fake()->create('surat-resmi-ttd.pdf', 250, 'application/pdf'))
            ->set('issueNote', 'Surat resmi telah disahkan.')
            ->call('submitIssue')
            ->assertHasNoErrors();

        $this->assertSame(LetterStatus::READY_TO_SEND, $letter->fresh()->status);

        // 8. Admin records dispatch to agency (sent)
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openSendModal', $letter->id)
            ->set('sendAgencyId', $agency->id)
            ->set('sendAt', '2026-12-05T10:00')
            ->set('sendNote', 'Dikirim ke portal Dinas Sosial Kabupaten.')
            ->call('submitSend')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::PENDING, $letter->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letter->response_status);

        // 9. Instansi confirms receipt: not_received -> received (must not mutate main or response status)
        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->set('receiptStatus', ReceiptStatus::NOT_RECEIVED->value)
            ->set('receiptNote', 'Dokumen fisik belum masuk meja sekretariat.')
            ->call('submitReceipt')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::NOT_RECEIVED, $letter->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letter->response_status);
        $this->assertNull($letter->received_at);

        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->set('receiptStatus', ReceiptStatus::RECEIVED->value)
            ->set('receiptNote', 'Surat telah diterima oleh bagian umum.')
            ->call('submitReceipt')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::RECEIVED, $letter->receipt_status);
        $this->assertSame(ResponseStatus::PENDING, $letter->response_status);
        $this->assertNotNull($letter->received_at);

        // 10. Instansi submits follow-up response: in_progress -> approved (must not mutate main or receipt status)
        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->set('responseStatus', ResponseStatus::IN_PROGRESS->value)
            ->set('responseNote', 'Sedang dijadwalkan oleh kepala bidang.')
            ->call('submitResponse')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::RECEIVED, $letter->receipt_status);
        $this->assertSame(ResponseStatus::IN_PROGRESS, $letter->response_status);

        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->set('responseStatus', ResponseStatus::APPROVED->value)
            ->set('responseNote', 'Izin penelitian disetujui mulai pekan depan.')
            ->set('responseFile', UploadedFile::fake()->create('surat-balasan-dinsos.pdf', 180, 'application/pdf'))
            ->call('submitResponse')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::SENT, $letter->status);
        $this->assertSame(ReceiptStatus::RECEIVED, $letter->receipt_status);
        $this->assertSame(ResponseStatus::APPROVED, $letter->response_status);
        $this->assertNotNull($letter->responded_at);

        // 11. Admin archives completed letter
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openArchiveModal', $letter->id)
            ->set('archiveNote', 'Proses surat selesai sepenuhnya.')
            ->call('submitArchive')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(LetterStatus::ARCHIVED, $letter->status);
        $this->assertSame(ReceiptStatus::RECEIVED, $letter->receipt_status);
        $this->assertSame(ResponseStatus::APPROVED, $letter->response_status);
        $this->assertNotNull($letter->archived_at);

        // 12. Verify complete chronological audit trail in letter_status_logs
        $logs = LetterStatusLog::where('letter_request_id', $letter->id)
            ->orderBy('id')
            ->get();

        $expectedTrail = [
            [LetterWorkflowService::STATUS_TYPE_MAIN, null, LetterStatus::SUBMITTED->value, $student->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::SUBMITTED->value, LetterStatus::VERIFYING->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::VERIFYING->value, LetterStatus::REVISION_NEEDED->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::REVISION_NEEDED->value, LetterStatus::SUBMITTED->value, $student->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::SUBMITTED->value, LetterStatus::PROCESSING->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::PROCESSING->value, LetterStatus::AWAITING_SIGNATURE->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::AWAITING_SIGNATURE->value, LetterStatus::READY_TO_SEND->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::READY_TO_SEND->value, LetterStatus::SENT->value, $admin->id],
            [LetterWorkflowService::STATUS_TYPE_RECEIPT, ReceiptStatus::PENDING->value, ReceiptStatus::NOT_RECEIVED->value, $instansi->id],
            [LetterWorkflowService::STATUS_TYPE_RECEIPT, ReceiptStatus::NOT_RECEIVED->value, ReceiptStatus::RECEIVED->value, $instansi->id],
            [LetterWorkflowService::STATUS_TYPE_RESPONSE, ResponseStatus::PENDING->value, ResponseStatus::IN_PROGRESS->value, $instansi->id],
            [LetterWorkflowService::STATUS_TYPE_RESPONSE, ResponseStatus::IN_PROGRESS->value, ResponseStatus::APPROVED->value, $instansi->id],
            [LetterWorkflowService::STATUS_TYPE_MAIN, LetterStatus::SENT->value, LetterStatus::ARCHIVED->value, $admin->id],
        ];

        $this->assertCount(count($expectedTrail), $logs);

        foreach ($expectedTrail as $index => [$expectedType, $expectedOld, $expectedNew, $expectedUserId]) {
            $log = $logs[$index];
            $this->assertSame($expectedType, $log->status_type, "Log #{$index} status_type mismatch");
            $this->assertSame($expectedOld, $log->old_status, "Log #{$index} old_status mismatch");
            $this->assertSame($expectedNew, $log->new_status, "Log #{$index} new_status mismatch");
            $this->assertSame($expectedUserId, $log->user_id, "Log #{$index} user_id mismatch");
            $this->assertNotNull($log->created_at);
        }

        // Shared timeline page and Admin ArchiveIndex display the completed letter and audit notes
        Livewire::actingAs($student)
            ->test(LetterDetail::class, ['letterRequest' => $letter])
            ->assertSee('777/UN25.1.2/KM/2026')
            ->assertSee('Berkas revisi sudah lengkap.')
            ->assertSee('Surat telah diterima oleh bagian umum.')
            ->assertSee('Izin penelitian disetujui mulai pekan depan.')
            ->assertSee('Proses surat selesai sepenuhnya.');

        Livewire::actingAs($admin)
            ->test(ArchiveIndex::class)
            ->assertSee('777/UN25.1.2/KM/2026')
            ->assertSee('Nadia Putri');
    }

    public function test_invalid_workflow_transitions_are_rejected_without_creating_audit_logs(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $instansi = User::factory()->instansi($agency)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Observasi', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);
        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Bappeda',
            'purpose' => 'Observasi perencanaan.',
            'planned_date' => now()->addDays(6)->toDateString(),
        ]);

        // Only 1 initial log exists
        $this->assertSame(1, LetterStatusLog::where('letter_request_id', $letter->id)->count());

        // Cannot issue, send, archive, confirm receipt, or respond while still in submitted status
        $invalidCalls = [
            fn () => $workflow->issueLetter($letter, $admin, '100/UN25/2026', LetterStatus::AWAITING_SIGNATURE),
            fn () => $workflow->sendLetter($letter, $admin, $agency->id),
            fn () => $workflow->archiveLetter($letter, $admin),
            fn () => $workflow->confirmReceipt($letter, $instansi, ReceiptStatus::RECEIVED),
            fn () => $workflow->submitAgencyResponse($letter, $instansi, ResponseStatus::APPROVED, 'Disetujui.'),
        ];

        foreach ($invalidCalls as $call) {
            try {
                $call();
                $this->fail('Expected InvalidArgumentException was not thrown.');
            } catch (InvalidArgumentException) {
                // Expected guard failure
            }
        }

        // Status and audit log count must remain unchanged
        $this->assertSame(LetterStatus::SUBMITTED, $letter->fresh()->status);
        $this->assertSame(1, LetterStatusLog::where('letter_request_id', $letter->id)->count());
    }
}
