<?php

namespace App\Services;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\LetterAttachment;
use App\Models\LetterRequest;
use App\Models\LetterStatusLog;
use App\Models\User;
use App\Notifications\LetterWorkflowNotification;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class LetterWorkflowService
{
    public const STATUS_TYPE_MAIN = 'main';

    public const STATUS_TYPE_RECEIPT = 'receipt';

    public const STATUS_TYPE_RESPONSE = 'response';

    /**
     * Resolve the storage disk used for letter attachments and documents.
     */
    public function storageDisk(): string
    {
        if (app()->runningUnitTests()) {
            return 'supabase';
        }

        $supabase = config('filesystems.disks.supabase', []);

        if (
            filled($supabase['key'] ?? null)
            && filled($supabase['secret'] ?? null)
            && filled($supabase['endpoint'] ?? null)
            && filled($supabase['bucket'] ?? null)
        ) {
            return 'supabase';
        }

        return 'local';
    }

    /**
     * Create a new letter request with attachments and initial audit log.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function createRequest(User $student, array $data, array $uploadedFiles = []): LetterRequest
    {
        $created = DB::transaction(function () use ($student, $data, $uploadedFiles): LetterRequest {
            $payload = $this->normalizeRequestPayload($data);

            $letterRequest = LetterRequest::create(array_merge($payload, [
                'user_id' => $student->id,
                'status' => LetterStatus::SUBMITTED,
                'receipt_status' => ReceiptStatus::PENDING,
                'response_status' => ResponseStatus::PENDING,
            ]));

            $this->storeAttachments($letterRequest, $uploadedFiles);

            $this->recordLog(
                letterRequest: $letterRequest,
                actor: $student,
                statusType: self::STATUS_TYPE_MAIN,
                oldStatus: null,
                newStatus: LetterStatus::SUBMITTED->value,
                note: 'Pengajuan surat baru dikirim oleh mahasiswa.'
            );

            return $letterRequest->fresh(['user', 'letterType', 'agency', 'attachments', 'logs.user']);
        });

        $this->notifyAdmins(
            letterRequest: $created,
            actor: $student,
            event: LetterWorkflowNotification::EVENT_SUBMITTED,
            title: 'Pengajuan Surat Baru',
            message: sprintf(
                '%s (%s) mengajukan %s untuk %s.',
                $student->name,
                $student->nim ?? '-',
                $created->letterType?->name ?? 'Surat',
                $created->course_or_activity
            )
        );

        return $created;
    }

    /**
     * Revise and resubmit a letter request that is currently in revision_needed status.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $uploadedFiles
     * @param  array<int, int|string>  $removeAttachmentIds
     */
    public function reviseRequest(
        LetterRequest $letterRequest,
        User $student,
        array $data,
        array $uploadedFiles = [],
        array $removeAttachmentIds = []
    ): LetterRequest {
        if ($letterRequest->user_id !== $student->id) {
            throw new InvalidArgumentException('Mahasiswa hanya dapat merevisi pengajuan miliknya sendiri.');
        }

        if (! $letterRequest->isEditableByStudent()) {
            throw new InvalidArgumentException('Pengajuan hanya dapat direvisi ketika berstatus Perlu Perbaikan Data.');
        }

        $updated = DB::transaction(function () use ($letterRequest, $student, $data, $uploadedFiles, $removeAttachmentIds): LetterRequest {
            $oldStatus = $letterRequest->status->value;
            $payload = $this->normalizeRequestPayload($data);

            $letterRequest->update(array_merge($payload, [
                'status' => LetterStatus::SUBMITTED,
                'revision_note' => null,
            ]));

            $this->deleteAttachments($letterRequest, $removeAttachmentIds);
            $this->storeAttachments($letterRequest, $uploadedFiles);

            $this->recordLog(
                letterRequest: $letterRequest,
                actor: $student,
                statusType: self::STATUS_TYPE_MAIN,
                oldStatus: $oldStatus,
                newStatus: LetterStatus::SUBMITTED->value,
                note: 'Mahasiswa memperbaiki data pengajuan dan mengirim ulang untuk verifikasi.'
            );

            return $letterRequest->fresh(['user', 'letterType', 'agency', 'attachments', 'logs.user']);
        });

        $this->notifyAdmins(
            letterRequest: $updated,
            actor: $student,
            event: LetterWorkflowNotification::EVENT_RESUBMITTED,
            title: 'Perbaikan Pengajuan Surat',
            message: sprintf(
                '%s (%s) mengirim ulang perbaikan pengajuan #%d (%s).',
                $student->name,
                $student->nim ?? '-',
                $updated->id,
                $updated->letterType?->name ?? 'Surat'
            )
        );

        return $updated;
    }

    /**
     * Transition the internal workflow status and write an audit log entry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function transitionMainStatus(
        LetterRequest $letterRequest,
        LetterStatus $newStatus,
        User $actor,
        ?string $note = null,
        array $attributes = []
    ): LetterRequest {
        $trimmedNote = $note !== null ? trim($note) : null;

        if ($newStatus === LetterStatus::REVISION_NEEDED) {
            $revisionNote = trim((string) ($trimmedNote ?: ($attributes['revision_note'] ?? '')));

            if ($revisionNote === '') {
                throw new InvalidArgumentException('Catatan revisi wajib diisi saat mengembalikan pengajuan untuk perbaikan.');
            }

            $attributes['revision_note'] = $revisionNote;
            $trimmedNote = $revisionNote;
        }

        if ($newStatus === LetterStatus::SENT && ! array_key_exists('sent_at', $attributes)) {
            $attributes['sent_at'] = $letterRequest->sent_at ?? now();
        }

        if ($newStatus === LetterStatus::ARCHIVED && ! array_key_exists('archived_at', $attributes)) {
            $attributes['archived_at'] = $letterRequest->archived_at ?? now();
        }

        $updated = DB::transaction(function () use ($letterRequest, $newStatus, $actor, $trimmedNote, $attributes): LetterRequest {
            $oldStatus = $letterRequest->status?->value;

            $letterRequest->update(array_merge($attributes, [
                'status' => $newStatus,
            ]));

            $this->recordLog(
                letterRequest: $letterRequest,
                actor: $actor,
                statusType: self::STATUS_TYPE_MAIN,
                oldStatus: $oldStatus,
                newStatus: $newStatus->value,
                note: $trimmedNote !== '' ? $trimmedNote : null
            );

            return $letterRequest->fresh(['user', 'letterType', 'agency', 'attachments', 'logs.user']);
        });

        $this->notifyForMainStatusTransition($updated, $newStatus, $actor, $trimmedNote);

        return $updated;
    }

    /**
     * Approve a submitted or verifying letter request so faculty admin can process it.
     */
    public function approveForProcessing(
        LetterRequest $letterRequest,
        User $admin,
        ?string $note = null
    ): LetterRequest {
        if (! in_array($letterRequest->status, [LetterStatus::SUBMITTED, LetterStatus::VERIFYING], true)) {
            throw new InvalidArgumentException('Hanya pengajuan berstatus Masuk atau Menunggu Verifikasi yang dapat disetujui.');
        }

        $trimmedNote = $note !== null ? trim($note) : '';

        return $this->transitionMainStatus(
            letterRequest: $letterRequest,
            newStatus: LetterStatus::PROCESSING,
            actor: $admin,
            note: $trimmedNote !== '' ? $trimmedNote : 'Pengajuan diverifikasi dan disetujui untuk diproses.',
            attributes: ['revision_note' => null]
        );
    }

    /**
     * Return a letter request to the student with a mandatory revision note.
     */
    public function returnForRevision(
        LetterRequest $letterRequest,
        User $admin,
        string $revisionNote
    ): LetterRequest {
        if (! in_array($letterRequest->status, [LetterStatus::SUBMITTED, LetterStatus::VERIFYING, LetterStatus::PROCESSING], true)) {
            throw new InvalidArgumentException('Pengajuan pada status saat ini tidak dapat dikembalikan untuk revisi.');
        }

        return $this->transitionMainStatus(
            letterRequest: $letterRequest,
            newStatus: LetterStatus::REVISION_NEEDED,
            actor: $admin,
            note: $revisionNote,
            attributes: ['revision_note' => trim($revisionNote)]
        );
    }

    /**
     * Record official letter number, optionally upload signed PDF, and move to awaiting_signature or ready_to_send.
     */
    public function issueLetter(
        LetterRequest $letterRequest,
        User $admin,
        string $letterNumber,
        LetterStatus $targetStatus,
        ?UploadedFile $issuedPdf = null,
        ?string $note = null
    ): LetterRequest {
        if (! in_array($letterRequest->status, [
            LetterStatus::PROCESSING,
            LetterStatus::AWAITING_SIGNATURE,
            LetterStatus::READY_TO_SEND,
        ], true)) {
            throw new InvalidArgumentException('Penerbitan surat hanya dapat dilakukan setelah pengajuan disetujui untuk diproses.');
        }

        if (! in_array($targetStatus, [LetterStatus::AWAITING_SIGNATURE, LetterStatus::READY_TO_SEND], true)) {
            throw new InvalidArgumentException('Status target penerbitan hanya boleh Menunggu Pengesahan atau Siap Dikirim.');
        }

        $trimmedNumber = trim($letterNumber);
        if ($trimmedNumber === '') {
            throw new InvalidArgumentException('Nomor surat resmi wajib diisi.');
        }

        if ($targetStatus === LetterStatus::READY_TO_SEND && $issuedPdf === null && ! filled($letterRequest->issued_file_path)) {
            throw new InvalidArgumentException('Unggah file PDF surat resmi terlebih dahulu sebelum menandai Siap Dikirim.');
        }

        $oldPath = $letterRequest->issued_file_path;
        $newPath = $oldPath;
        $disk = $this->storageDisk();

        if ($issuedPdf instanceof UploadedFile) {
            $newPath = $issuedPdf->store("issued-letters/{$letterRequest->id}", $disk);
        }

        $trimmedNote = $note !== null ? trim($note) : '';
        $defaultNote = $targetStatus === LetterStatus::READY_TO_SEND
            ? "Surat diterbitkan dan disahkan dengan nomor {$trimmedNumber}."
            : "Nomor surat {$trimmedNumber} dicatat dan menunggu pengesahan.";

        $updated = $this->transitionMainStatus(
            letterRequest: $letterRequest,
            newStatus: $targetStatus,
            actor: $admin,
            note: $trimmedNote !== '' ? $trimmedNote : $defaultNote,
            attributes: [
                'letter_number' => $trimmedNumber,
                'issued_file_path' => $newPath,
            ]
        );

        if ($issuedPdf instanceof UploadedFile && filled($oldPath) && $oldPath !== $newPath && Storage::disk($disk)->exists($oldPath)) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $updated;
    }

    /**
     * Record external dispatch to a registered agency, persist sent_at, and mark status as sent.
     */
    public function sendLetter(
        LetterRequest $letterRequest,
        User $admin,
        int $agencyId,
        Carbon|string|null $sentAt = null,
        ?string $note = null
    ): LetterRequest {
        if ($letterRequest->status !== LetterStatus::READY_TO_SEND) {
            throw new InvalidArgumentException('Hanya surat berstatus Siap Dikirim yang dapat dicatat pengirimannya.');
        }

        $agency = Agency::find($agencyId);
        if (! $agency) {
            throw new InvalidArgumentException('Instansi tujuan tidak ditemukan.');
        }

        $sentAtTimestamp = match (true) {
            $sentAt instanceof Carbon => $sentAt,
            filled($sentAt) => Carbon::parse((string) $sentAt),
            default => now(),
        };

        $trimmedNote = $note !== null ? trim($note) : '';
        $defaultNote = "Surat resmi dikirim ke {$agency->name}.";

        return $this->transitionMainStatus(
            letterRequest: $letterRequest,
            newStatus: LetterStatus::SENT,
            actor: $admin,
            note: $trimmedNote !== '' ? $trimmedNote : $defaultNote,
            attributes: [
                'agency_id' => $agency->id,
                'sent_at' => $sentAtTimestamp,
            ]
        );
    }

    /**
     * Mark a sent letter as completed and store it in the digital archive.
     */
    public function archiveLetter(
        LetterRequest $letterRequest,
        User $admin,
        ?string $note = null
    ): LetterRequest {
        if ($letterRequest->status !== LetterStatus::SENT) {
            throw new InvalidArgumentException('Hanya surat berstatus Sudah Dikirim yang dapat diselesaikan dan diarsipkan.');
        }

        $trimmedNote = $note !== null ? trim($note) : '';
        $defaultNote = 'Surat dinyatakan selesai dan disimpan ke dalam arsip digital.';

        return $this->transitionMainStatus(
            letterRequest: $letterRequest,
            newStatus: LetterStatus::ARCHIVED,
            actor: $admin,
            note: $trimmedNote !== '' ? $trimmedNote : $defaultNote,
            attributes: [
                'archived_at' => now(),
            ]
        );
    }

    /**
     * Confirm external agency receipt (received or not_received) and record audit log.
     */
    public function confirmReceipt(
        LetterRequest $letterRequest,
        User $instansiUser,
        ReceiptStatus $receiptStatus,
        ?string $note = null
    ): LetterRequest {
        $this->guardAgencyOwnership($letterRequest, $instansiUser);

        if (! in_array($letterRequest->status, [LetterStatus::SENT, LetterStatus::ARCHIVED], true)) {
            throw new InvalidArgumentException('Konfirmasi penerimaan hanya dapat dilakukan untuk surat keluar yang sudah dikirim.');
        }

        if (! in_array($receiptStatus, [ReceiptStatus::RECEIVED, ReceiptStatus::NOT_RECEIVED], true)) {
            throw new InvalidArgumentException('Status konfirmasi penerimaan hanya boleh Sudah Diterima atau Belum Diterima.');
        }

        $trimmedNote = $note !== null ? trim($note) : '';
        $defaultNote = $receiptStatus === ReceiptStatus::RECEIVED
            ? 'Instansi mengonfirmasi surat telah diterima.'
            : 'Instansi mengonfirmasi surat belum diterima.';

        return $this->transitionReceiptStatus(
            letterRequest: $letterRequest,
            newStatus: $receiptStatus,
            actor: $instansiUser,
            note: $trimmedNote !== '' ? $trimmedNote : $defaultNote,
            attributes: [
                'received_at' => $receiptStatus === ReceiptStatus::RECEIVED ? now() : null,
            ]
        );
    }

    /**
     * Record external agency follow-up response, optional reply file, and audit log.
     */
    public function submitAgencyResponse(
        LetterRequest $letterRequest,
        User $instansiUser,
        ResponseStatus $responseStatus,
        string $responseNote,
        ?UploadedFile $responseFile = null
    ): LetterRequest {
        $this->guardAgencyOwnership($letterRequest, $instansiUser);

        if (! in_array($letterRequest->status, [LetterStatus::SENT, LetterStatus::ARCHIVED], true)) {
            throw new InvalidArgumentException('Respons tindak lanjut hanya dapat diberikan untuk surat keluar yang sudah dikirim.');
        }

        if (! in_array($responseStatus, [
            ResponseStatus::IN_PROGRESS,
            ResponseStatus::APPROVED,
            ResponseStatus::REJECTED,
            ResponseStatus::NEEDS_INFO,
        ], true)) {
            throw new InvalidArgumentException('Status respons instansi tidak valid.');
        }

        $trimmedNote = trim($responseNote);
        if ($trimmedNote === '') {
            throw new InvalidArgumentException('Catatan respons tindak lanjut wajib diisi.');
        }

        $oldPath = $letterRequest->response_file_path;
        $newPath = $oldPath;
        $disk = $this->storageDisk();

        if ($responseFile instanceof UploadedFile) {
            $newPath = $responseFile->store("agency-responses/{$letterRequest->id}", $disk);
        }

        $updated = $this->transitionResponseStatus(
            letterRequest: $letterRequest,
            newStatus: $responseStatus,
            actor: $instansiUser,
            note: $trimmedNote,
            attributes: [
                'response_note' => $trimmedNote,
                'response_file_path' => $newPath,
                'responded_at' => now(),
            ]
        );

        if ($responseFile instanceof UploadedFile && filled($oldPath) && $oldPath !== $newPath && Storage::disk($disk)->exists($oldPath)) {
            Storage::disk($disk)->delete($oldPath);
        }

        return $updated;
    }

    /**
     * Transition the external agency receipt status and write an audit log entry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function transitionReceiptStatus(
        LetterRequest $letterRequest,
        ReceiptStatus $newStatus,
        User $actor,
        ?string $note = null,
        array $attributes = []
    ): LetterRequest {
        if ($newStatus === ReceiptStatus::RECEIVED && ! array_key_exists('received_at', $attributes)) {
            $attributes['received_at'] = now();
        }

        $updated = DB::transaction(function () use ($letterRequest, $newStatus, $actor, $note, $attributes): LetterRequest {
            $oldStatus = $letterRequest->receipt_status?->value;

            $letterRequest->update(array_merge($attributes, [
                'receipt_status' => $newStatus,
            ]));

            $this->recordLog(
                letterRequest: $letterRequest,
                actor: $actor,
                statusType: self::STATUS_TYPE_RECEIPT,
                oldStatus: $oldStatus,
                newStatus: $newStatus->value,
                note: $note !== null && trim($note) !== '' ? trim($note) : null
            );

            return $letterRequest->fresh(['user', 'letterType', 'agency', 'attachments', 'logs.user']);
        });

        $recipients = $this->adminRecipients();
        if ($updated->user) {
            $recipients->push($updated->user);
        }

        $letterRef = $updated->letter_number ? " ({$updated->letter_number})" : " #{$updated->id}";
        $this->sendNotification(
            recipients: $recipients,
            actor: $actor,
            letterRequest: $updated,
            event: LetterWorkflowNotification::EVENT_RECEIPT_CONFIRMED,
            title: 'Konfirmasi Penerimaan Instansi',
            message: sprintf(
                '%s mengonfirmasi penerimaan surat%s: %s.',
                $updated->destinationAgencyName(),
                $letterRef,
                $newStatus->label()
            )
        );

        return $updated;
    }

    /**
     * Transition the external agency response status and write an audit log entry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function transitionResponseStatus(
        LetterRequest $letterRequest,
        ResponseStatus $newStatus,
        User $actor,
        ?string $note = null,
        array $attributes = []
    ): LetterRequest {
        $trimmedNote = $note !== null ? trim($note) : null;

        if ($newStatus !== ResponseStatus::PENDING && ! array_key_exists('responded_at', $attributes)) {
            $attributes['responded_at'] = now();
        }

        if ($trimmedNote !== null && $trimmedNote !== '' && ! array_key_exists('response_note', $attributes)) {
            $attributes['response_note'] = $trimmedNote;
        }

        $updated = DB::transaction(function () use ($letterRequest, $newStatus, $actor, $trimmedNote, $attributes): LetterRequest {
            $oldStatus = $letterRequest->response_status?->value;

            $letterRequest->update(array_merge($attributes, [
                'response_status' => $newStatus,
            ]));

            $this->recordLog(
                letterRequest: $letterRequest,
                actor: $actor,
                statusType: self::STATUS_TYPE_RESPONSE,
                oldStatus: $oldStatus,
                newStatus: $newStatus->value,
                note: $trimmedNote !== '' ? $trimmedNote : null
            );

            return $letterRequest->fresh(['user', 'letterType', 'agency', 'attachments', 'logs.user']);
        });

        $recipients = $this->adminRecipients();
        if ($updated->user) {
            $recipients->push($updated->user);
        }

        $letterRef = $updated->letter_number ? " ({$updated->letter_number})" : " #{$updated->id}";
        $this->sendNotification(
            recipients: $recipients,
            actor: $actor,
            letterRequest: $updated,
            event: LetterWorkflowNotification::EVENT_AGENCY_RESPONDED,
            title: 'Respons Tindak Lanjut Instansi',
            message: sprintf(
                '%s memberikan respons (%s) untuk surat%s.',
                $updated->destinationAgencyName(),
                $newStatus->label(),
                $letterRef
            )
        );

        return $updated;
    }

    /**
     * Store uploaded attachment files for a letter request.
     *
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function storeAttachments(LetterRequest $letterRequest, array $uploadedFiles): void
    {
        $disk = $this->storageDisk();

        foreach ($uploadedFiles as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("attachments/{$letterRequest->id}", $disk);

            LetterAttachment::create([
                'letter_request_id' => $letterRequest->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }
    }

    /**
     * Delete selected attachments owned by the given letter request.
     *
     * @param  array<int, int|string>  $attachmentIds
     */
    private function deleteAttachments(LetterRequest $letterRequest, array $attachmentIds): void
    {
        $ids = array_values(array_filter(array_map('intval', $attachmentIds)));

        if ($ids === []) {
            return;
        }

        $disk = $this->storageDisk();
        $attachments = $letterRequest->attachments()->whereIn('id', $ids)->get();

        foreach ($attachments as $attachment) {
            if (filled($attachment->file_path) && Storage::disk($disk)->exists($attachment->file_path)) {
                Storage::disk($disk)->delete($attachment->file_path);
            }

            $attachment->delete();
        }
    }

    /**
     * Normalize request payload fields before persisting.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeRequestPayload(array $data): array
    {
        $agencyId = ! empty($data['agency_id']) ? (int) $data['agency_id'] : null;

        $groupMembers = collect($data['group_members'] ?? [])
            ->map(fn ($member): array => [
                'name' => trim((string) ($member['name'] ?? '')),
                'nim' => trim((string) ($member['nim'] ?? '')),
            ])
            ->filter(fn (array $member): bool => $member['name'] !== '' || $member['nim'] !== '')
            ->values()
            ->all();

        return [
            'letter_type_id' => (int) $data['letter_type_id'],
            'agency_id' => $agencyId,
            'custom_agency_name' => $agencyId ? null : trim((string) ($data['custom_agency_name'] ?? '')),
            'custom_agency_address' => $agencyId ? null : trim((string) ($data['custom_agency_address'] ?? '')),
            'course_or_activity' => trim((string) $data['course_or_activity']),
            'group_members' => $groupMembers === [] ? null : $groupMembers,
            'purpose' => trim((string) $data['purpose']),
            'planned_date' => $data['planned_date'],
        ];
    }

    /**
     * Ensure the acting agency user owns the target letter request.
     */
    private function guardAgencyOwnership(LetterRequest $letterRequest, User $instansiUser): void
    {
        if (! $instansiUser->isInstansi() || $instansiUser->agency_id === null || $letterRequest->agency_id !== $instansiUser->agency_id) {
            throw new InvalidArgumentException('Anda tidak memiliki akses untuk memproses surat instansi lain.');
        }
    }

    /**
     * Persist a single audit trail row in letter_status_logs.
     */
    private function recordLog(
        LetterRequest $letterRequest,
        User $actor,
        string $statusType,
        ?string $oldStatus,
        string $newStatus,
        ?string $note = null
    ): void {
        LetterStatusLog::create([
            'letter_request_id' => $letterRequest->id,
            'user_id' => $actor->id,
            'status_type' => $statusType,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'note' => $note,
            'created_at' => now(),
        ]);
    }

    /**
     * Dispatch database notifications after a main workflow status transition.
     */
    private function notifyForMainStatusTransition(
        LetterRequest $letterRequest,
        LetterStatus $newStatus,
        User $actor,
        ?string $note
    ): void {
        $student = $letterRequest->user;
        $letterName = $letterRequest->letterType?->name ?? 'Surat';
        $letterRef = $letterRequest->letter_number
            ? "#{$letterRequest->id} ({$letterRequest->letter_number})"
            : "#{$letterRequest->id} ({$letterName})";

        if ($newStatus === LetterStatus::REVISION_NEEDED) {
            if ($student) {
                $this->sendNotification(
                    recipients: collect([$student]),
                    actor: $actor,
                    letterRequest: $letterRequest,
                    event: LetterWorkflowNotification::EVENT_REVISION_NEEDED,
                    title: 'Pengajuan Perlu Perbaikan Data',
                    message: sprintf(
                        'Pengajuan %s dikembalikan untuk revisi: %s',
                        $letterRef,
                        $note ?? 'Mohon periksa catatan revisi dari Admin Fakultas.'
                    )
                );
            }

            return;
        }

        if ($newStatus === LetterStatus::SENT) {
            if ($student) {
                $this->sendNotification(
                    recipients: collect([$student]),
                    actor: $actor,
                    letterRequest: $letterRequest,
                    event: LetterWorkflowNotification::EVENT_SENT_TO_AGENCY,
                    title: 'Surat Resmi Telah Dikirim',
                    message: sprintf(
                        'Surat %s telah dikirim ke %s.',
                        $letterRef,
                        $letterRequest->destinationAgencyName()
                    )
                );
            }

            $agencyUsers = $this->agencyRecipients($letterRequest->agency_id);
            if ($agencyUsers->isNotEmpty()) {
                $this->sendNotification(
                    recipients: $agencyUsers,
                    actor: $actor,
                    letterRequest: $letterRequest,
                    event: LetterWorkflowNotification::EVENT_SENT_TO_AGENCY,
                    title: 'Surat Masuk Baru',
                    message: sprintf(
                        'Surat resmi nomor %s (%s) untuk kegiatan %s telah dikirim ke instansi Anda.',
                        $letterRequest->letter_number ?? "#{$letterRequest->id}",
                        $letterName,
                        $letterRequest->course_or_activity
                    )
                );
            }

            return;
        }

        if ($newStatus === LetterStatus::ARCHIVED) {
            if ($student) {
                $this->sendNotification(
                    recipients: collect([$student]),
                    actor: $actor,
                    letterRequest: $letterRequest,
                    event: LetterWorkflowNotification::EVENT_ARCHIVED,
                    title: 'Surat Selesai & Diarsipkan',
                    message: sprintf('Surat %s telah selesai dan disimpan ke arsip digital.', $letterRef)
                );
            }

            return;
        }

        if ($student && $actor->id !== $student->id) {
            $this->sendNotification(
                recipients: collect([$student]),
                actor: $actor,
                letterRequest: $letterRequest,
                event: LetterWorkflowNotification::EVENT_STATUS_UPDATED,
                title: 'Pembaruan Status Pengajuan',
                message: sprintf('Status pengajuan %s diperbarui menjadi %s.', $letterRef, $newStatus->label())
            );
        }
    }

    /**
     * Notify all admin users for a letter workflow event.
     */
    private function notifyAdmins(
        LetterRequest $letterRequest,
        User $actor,
        string $event,
        string $title,
        string $message
    ): void {
        $this->sendNotification(
            recipients: $this->adminRecipients(),
            actor: $actor,
            letterRequest: $letterRequest,
            event: $event,
            title: $title,
            message: $message
        );
    }

    /**
     * @return Collection<int, User>
     */
    private function adminRecipients(): Collection
    {
        return User::query()->where('role', UserRole::ADMIN)->get();
    }

    /**
     * @return Collection<int, User>
     */
    private function agencyRecipients(?int $agencyId): Collection
    {
        if ($agencyId === null) {
            return collect();
        }

        return User::query()
            ->where('role', UserRole::INSTANSI)
            ->where('agency_id', $agencyId)
            ->get();
    }

    /**
     * @param  Collection<int, User>  $recipients
     */
    private function sendNotification(
        Collection $recipients,
        User $actor,
        LetterRequest $letterRequest,
        string $event,
        string $title,
        string $message
    ): void {
        $targets = $recipients
            ->filter(fn ($user): bool => $user instanceof User && $user->id !== $actor->id)
            ->unique('id')
            ->values();

        if ($targets->isEmpty()) {
            return;
        }

        Notification::send($targets, new LetterWorkflowNotification(
            event: $event,
            title: $title,
            message: $message,
            letterRequest: $letterRequest,
            actor: $actor,
            url: route('letters.show', $letterRequest),
        ));
    }
}
