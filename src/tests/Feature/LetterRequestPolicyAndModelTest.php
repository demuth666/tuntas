<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Models\Agency;
use App\Models\LetterAttachment;
use App\Models\LetterRequest;
use App\Models\LetterStatusLog;
use App\Models\LetterType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterRequestPolicyAndModelTest extends TestCase
{
    use RefreshDatabase;

    private function makeLetterRequest(User $student, ?Agency $agency = null, LetterStatus $status = LetterStatus::SUBMITTED): LetterRequest
    {
        $letterType = LetterType::firstOrCreate(
            ['code' => 'OBS'],
            ['name' => 'Surat Izin Observasi', 'description' => 'Test', 'is_active' => true]
        );

        return LetterRequest::create([
            'user_id' => $student->id,
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency?->id,
            'custom_agency_name' => $agency ? null : 'Instansi Manual',
            'custom_agency_address' => $agency ? null : 'Jl. Manual No. 1',
            'course_or_activity' => 'Metode Penelitian Sosial',
            'group_members' => [
                ['name' => 'Anggota 1', 'nim' => '22011099'],
            ],
            'purpose' => 'Observasi layanan publik',
            'planned_date' => now()->addDays(7)->toDateString(),
            'status' => $status,
            'receipt_status' => ReceiptStatus::PENDING,
            'response_status' => ResponseStatus::PENDING,
        ]);
    }

    public function test_mahasiswa_can_only_view_and_revise_own_requests_when_revision_needed(): void
    {
        $studentA = User::factory()->mahasiswa()->create();
        $studentB = User::factory()->mahasiswa()->create();

        $submittedLetter = $this->makeLetterRequest($studentA, null, LetterStatus::SUBMITTED);
        $revisionLetter = $this->makeLetterRequest($studentA, null, LetterStatus::REVISION_NEEDED);

        $this->assertTrue($studentA->can('view', $submittedLetter));
        $this->assertFalse($studentB->can('view', $submittedLetter));

        $this->assertFalse($studentA->can('update', $submittedLetter));
        $this->assertTrue($studentA->can('update', $revisionLetter));
        $this->assertFalse($studentB->can('update', $revisionLetter));

        $this->assertTrue($studentA->can('create', LetterRequest::class));
        $this->assertFalse($studentA->can('verify', $submittedLetter));
        $this->assertFalse($studentA->can('confirmReceipt', $submittedLetter));
    }

    public function test_instansi_can_only_access_letters_addressed_to_its_own_agency(): void
    {
        $agencyA = Agency::create(['name' => 'Dinas A', 'type' => 'Dinas']);
        $agencyB = Agency::create(['name' => 'Dinas B', 'type' => 'Dinas']);

        $instansiA = User::factory()->instansi($agencyA)->create();
        $instansiB = User::factory()->instansi($agencyB)->create();
        $student = User::factory()->mahasiswa()->create();

        $letterForA = $this->makeLetterRequest($student, $agencyA, LetterStatus::SENT);
        $letterManual = $this->makeLetterRequest($student, null, LetterStatus::SENT);

        $this->assertTrue($instansiA->can('view', $letterForA));
        $this->assertTrue($instansiA->can('confirmReceipt', $letterForA));
        $this->assertTrue($instansiA->can('respond', $letterForA));

        $this->assertFalse($instansiB->can('view', $letterForA));
        $this->assertFalse($instansiB->can('confirmReceipt', $letterForA));
        $this->assertFalse($instansiB->can('respond', $letterForA));

        $this->assertFalse($instansiA->can('view', $letterManual));
        $this->assertFalse($instansiA->can('update', $letterForA));
    }

    public function test_admin_has_full_policy_permissions(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas A', 'type' => 'Dinas']);
        $letter = $this->makeLetterRequest($student, $agency);

        $this->assertTrue($admin->can('view', $letter));
        $this->assertTrue($admin->can('update', $letter));
        $this->assertTrue($admin->can('verify', $letter));
        $this->assertTrue($admin->can('issue', $letter));
        $this->assertTrue($admin->can('send', $letter));
        $this->assertTrue($admin->can('archive', $letter));
        $this->assertTrue($admin->can('delete', $letter));
    }

    public function test_models_relations_and_casts_work_correctly(): void
    {
        $agency = Agency::create(['name' => 'Bappeda', 'type' => 'Lembaga']);
        $student = User::factory()->mahasiswa()->create();
        $letter = $this->makeLetterRequest($student, $agency);

        $attachment = LetterAttachment::create([
            'letter_request_id' => $letter->id,
            'file_name' => 'proposal.pdf',
            'file_path' => "attachments/{$letter->id}/proposal.pdf",
            'file_type' => 'application/pdf',
            'file_size' => 102400,
        ]);

        $log = LetterStatusLog::create([
            'letter_request_id' => $letter->id,
            'user_id' => $student->id,
            'status_type' => 'main',
            'old_status' => null,
            'new_status' => LetterStatus::SUBMITTED->value,
            'note' => 'Pengajuan awal dibuat.',
        ]);

        $letter->refresh();

        $this->assertSame($student->id, $letter->user->id);
        $this->assertSame($agency->id, $letter->agency->id);
        $this->assertSame('Bappeda', $letter->destinationAgencyName());
        $this->assertIsArray($letter->group_members);
        $this->assertSame('22011099', $letter->group_members[0]['nim']);
        $this->assertCount(1, $letter->attachments);
        $this->assertSame($attachment->id, $letter->attachments->first()->id);
        $this->assertCount(1, $letter->logs);
        $this->assertSame($log->id, $letter->logs->first()->id);
    }
}
