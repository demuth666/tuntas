<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Livewire\Instansi\Dashboard as InstansiDashboard;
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

class InstansiPortalTest extends TestCase
{
    use RefreshDatabase;

    private function createSentLetter(
        User $admin,
        User $student,
        Agency $agency,
        LetterType $letterType,
        string $letterNumber,
        string $courseOrActivity,
        bool $archive = false
    ): LetterRequest {
        $workflow = app(LetterWorkflowService::class);

        $letter = $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => $courseOrActivity,
            'purpose' => "Permohonan {$courseOrActivity} di {$agency->name}.",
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
        $letter = $workflow->sendLetter($letter, $admin, $agency->id);

        if ($archive) {
            $letter = $workflow->transitionMainStatus($letter, LetterStatus::ARCHIVED, $admin, 'Diarsipkan.');
        }

        return $letter;
    }

    public function test_instansi_dashboard_only_displays_sent_or_archived_letters_for_own_agency_and_supports_filters(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create(['name' => 'Rina Maharani', 'nim' => '22011050']);
        $agencyA = Agency::create(['name' => 'Dinas Sosial', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);

        $workflow = app(LetterWorkflowService::class);

        // Sent letter for agency A (visible)
        $sentLetterA = $this->createSentLetter(
            $admin,
            $student,
            $agencyA,
            $letterType,
            '101/UN25/KM/2026',
            'Observasi Layanan Sosial'
        );

        // Archived letter for agency A (visible)
        $archivedLetterA = $this->createSentLetter(
            $admin,
            $student,
            $agencyA,
            $letterType,
            '102/UN25/KM/2026',
            'Penelitian Kesejahteraan',
            archive: true
        );
        $workflow->confirmReceipt($archivedLetterA, $instansiA, ReceiptStatus::RECEIVED);
        $workflow->submitAgencyResponse($archivedLetterA, $instansiA, ResponseStatus::APPROVED, 'Permohonan disetujui penuh.');

        // Unsent draft letter for agency A (hidden until sent)
        $workflow->createRequest($student, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agencyA->id,
            'course_or_activity' => 'Draf Belum Dikirim',
            'purpose' => 'Belum diverifikasi admin.',
            'planned_date' => now()->addDays(10)->toDateString(),
        ]);

        // Sent letter for agency B (hidden)
        $this->createSentLetter(
            $admin,
            $student,
            $agencyB,
            $letterType,
            '999/UN25/KM/2026',
            'Observasi Rahasia Bappeda'
        );

        Livewire::actingAs($instansiA)
            ->test(InstansiDashboard::class)
            ->assertSee('101/UN25/KM/2026')
            ->assertSee('102/UN25/KM/2026')
            ->assertDontSee('Draf Belum Dikirim')
            ->assertDontSee('999/UN25/KM/2026')
            ->assertDontSee('Observasi Rahasia Bappeda')
            // Filter by receipt status
            ->set('receiptFilter', ReceiptStatus::RECEIVED->value)
            ->assertSee('102/UN25/KM/2026')
            ->assertDontSee('101/UN25/KM/2026')
            // Reset and filter by response status
            ->call('resetFilters')
            ->set('responseFilter', ResponseStatus::PENDING->value)
            ->assertSee('101/UN25/KM/2026')
            ->assertDontSee('102/UN25/KM/2026')
            // Search by letter number
            ->call('resetFilters')
            ->set('search', '101/UN25')
            ->assertSee('Observasi Layanan Sosial')
            ->assertDontSee('Penelitian Kesejahteraan');

        $this->assertSame(LetterStatus::SENT, $sentLetterA->fresh()->status);
    }

    public function test_instansi_can_preview_and_download_issued_pdf_while_other_agency_is_forbidden(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();
        $agencyA = Agency::create(['name' => 'Dinas Pendidikan', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Dinas Kesehatan', 'type' => 'Dinas']);
        $instansiA = User::factory()->instansi($agencyA)->create();
        $instansiB = User::factory()->instansi($agencyB)->create();
        $letterType = LetterType::create(['code' => 'PNL', 'name' => 'Surat Izin Penelitian', 'is_active' => true]);

        $letter = $this->createSentLetter(
            $admin,
            $studentA,
            $agencyA,
            $letterType,
            '200/UN25/KM/2026',
            'Penelitian Pendidikan Dasar'
        );

        // Authorized agency user can preview (inline) and download
        $previewResponse = $this->actingAs($instansiA)
            ->get(route('letters.documents.preview', [$letter, 'issued']))
            ->assertOk();

        $this->assertStringContainsString('inline', (string) $previewResponse->headers->get('Content-Disposition'));

        $this->actingAs($instansiA)
            ->get(route('letters.documents.download', [$letter, 'issued']))
            ->assertOk();

        // Owner student can also preview
        $this->actingAs($studentA)
            ->get(route('letters.documents.preview', [$letter, 'issued']))
            ->assertOk();

        // Other agency and other student are forbidden
        $this->actingAs($instansiB)
            ->get(route('letters.documents.preview', [$letter, 'issued']))
            ->assertForbidden();

        $this->actingAs($instansiB)
            ->get(route('letters.documents.download', [$letter, 'issued']))
            ->assertForbidden();

        $this->actingAs($studentB)
            ->get(route('letters.documents.preview', [$letter, 'issued']))
            ->assertForbidden();
    }

    public function test_instansi_can_confirm_receipt_received_and_not_received_with_audit_logs(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Kecamatan Sumbersari', 'type' => 'Kecamatan']);
        $otherAgency = Agency::create(['name' => 'Kecamatan Kaliwates', 'type' => 'Kecamatan']);
        $instansi = User::factory()->instansi($agency)->create();
        $otherInstansi = User::factory()->instansi($otherAgency)->create();
        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);

        $letter = $this->createSentLetter(
            $admin,
            $student,
            $agency,
            $letterType,
            '305/UN25/KM/2026',
            'Observasi Layanan Kecamatan'
        );

        // Other agency cannot open receipt modal
        Livewire::actingAs($otherInstansi)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->assertForbidden();

        // Confirm not_received first
        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->assertSet('showReceiptModal', true)
            ->set('receiptStatus', ReceiptStatus::NOT_RECEIVED->value)
            ->set('receiptNote', 'Berkas belum sampai di loket sekretariat.')
            ->call('submitReceipt')
            ->assertHasNoErrors()
            ->assertSet('showReceiptModal', false);

        $letter->refresh();
        $this->assertSame(ReceiptStatus::NOT_RECEIVED, $letter->receipt_status);
        $this->assertNull($letter->received_at);

        // Confirm received
        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openReceiptModal', $letter->id)
            ->set('receiptStatus', ReceiptStatus::RECEIVED->value)
            ->set('receiptNote', 'Sudah diterima oleh Sekretaris Camat.')
            ->call('submitReceipt')
            ->assertHasNoErrors()
            ->assertSet('showReceiptModal', false);

        $letter->refresh();
        $this->assertSame(ReceiptStatus::RECEIVED, $letter->receipt_status);
        $this->assertNotNull($letter->received_at);

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $instansi->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_RECEIPT,
            'old_status' => ReceiptStatus::NOT_RECEIVED->value,
            'new_status' => ReceiptStatus::RECEIVED->value,
            'note' => 'Sudah diterima oleh Sekretaris Camat.',
        ]);
    }

    public function test_instansi_can_submit_response_with_optional_reply_file_and_enforces_validation_and_rbac(): void
    {
        Storage::fake('supabase');

        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas Pariwisata', 'type' => 'Dinas']);
        $otherAgency = Agency::create(['name' => 'Dinas Perhubungan', 'type' => 'Dinas']);
        $instansi = User::factory()->instansi($agency)->create();
        $otherInstansi = User::factory()->instansi($otherAgency)->create();
        $letterType = LetterType::create(['code' => 'PNG', 'name' => 'Surat Pengantar Magang', 'is_active' => true]);

        $letter = $this->createSentLetter(
            $admin,
            $student,
            $agency,
            $letterType,
            '410/UN25/KM/2026',
            'Magang Promosi Wisata'
        );

        // Other agency cannot open response modal
        Livewire::actingAs($otherInstansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->assertForbidden();

        // Validation: missing status/note and invalid file extension
        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->set('responseStatus', '')
            ->set('responseNote', '')
            ->set('responseFile', UploadedFile::fake()->create('virus.exe', 100))
            ->call('submitResponse')
            ->assertHasErrors(['responseStatus', 'responseNote', 'responseFile']);

        // Valid submission with response file to agency-responses/{id}/
        $replyPdf = UploadedFile::fake()->create('balasan-resmi.pdf', 240, 'application/pdf');

        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->assertSet('showResponseModal', true)
            ->set('responseStatus', ResponseStatus::APPROVED->value)
            ->set('responseNote', 'Permohonan magang disetujui. Mahasiswa harap melapor ke Subbag Umum.')
            ->set('responseFile', $replyPdf)
            ->call('submitResponse')
            ->assertHasNoErrors()
            ->assertSet('showResponseModal', false);

        $letter->refresh();
        $firstPath = $letter->response_file_path;

        $this->assertSame(ResponseStatus::APPROVED, $letter->response_status);
        $this->assertSame('Permohonan magang disetujui. Mahasiswa harap melapor ke Subbag Umum.', $letter->response_note);
        $this->assertNotNull($letter->responded_at);
        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith("agency-responses/{$letter->id}/", $firstPath);
        Storage::disk('supabase')->assertExists($firstPath);

        $this->assertDatabaseHas('letter_status_logs', [
            'letter_request_id' => $letter->id,
            'user_id' => $instansi->id,
            'status_type' => LetterWorkflowService::STATUS_TYPE_RESPONSE,
            'old_status' => ResponseStatus::PENDING->value,
            'new_status' => ResponseStatus::APPROVED->value,
            'note' => 'Permohonan magang disetujui. Mahasiswa harap melapor ke Subbag Umum.',
        ]);

        // Authorized student & instansi can preview and download response file
        $this->actingAs($student)
            ->get(route('letters.documents.preview', [$letter, 'response']))
            ->assertOk();

        $this->actingAs($instansi)
            ->get(route('letters.documents.download', [$letter, 'response']))
            ->assertOk();

        // Updating response with a new file replaces the old one cleanly
        $newReplyImage = UploadedFile::fake()->image('surat-balasan-baru.png');

        Livewire::actingAs($instansi)
            ->test(InstansiDashboard::class)
            ->call('openResponseModal', $letter->id)
            ->set('responseStatus', ResponseStatus::NEEDS_INFO->value)
            ->set('responseNote', 'Mohon lengkapi jadwal kehadiran mahasiswa selama magang.')
            ->set('responseFile', $newReplyImage)
            ->call('submitResponse')
            ->assertHasNoErrors();

        $letter->refresh();
        $this->assertSame(ResponseStatus::NEEDS_INFO, $letter->response_status);
        $this->assertNotSame($firstPath, $letter->response_file_path);
        Storage::disk('supabase')->assertMissing($firstPath);
        Storage::disk('supabase')->assertExists($letter->response_file_path);
    }
}
