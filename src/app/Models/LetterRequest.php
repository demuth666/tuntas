<?php

namespace App\Models;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'letter_type_id',
    'agency_id',
    'custom_agency_name',
    'custom_agency_address',
    'course_or_activity',
    'group_members',
    'purpose',
    'planned_date',
    'letter_number',
    'issued_file_path',
    'sent_at',
    'status',
    'revision_note',
    'receipt_status',
    'received_at',
    'response_status',
    'response_note',
    'response_file_path',
    'responded_at',
    'archived_at',
])]
class LetterRequest extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'group_members' => 'array',
            'planned_date' => 'date',
            'sent_at' => 'datetime',
            'received_at' => 'datetime',
            'responded_at' => 'datetime',
            'archived_at' => 'datetime',
            'status' => LetterStatus::class,
            'receipt_status' => ReceiptStatus::class,
            'response_status' => ResponseStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(LetterAttachment::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LetterStatusLog::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function destinationAgencyName(): string
    {
        return $this->agency?->name ?? $this->custom_agency_name ?? '-';
    }

    public function destinationAgencyAddress(): ?string
    {
        return $this->agency?->address ?? $this->custom_agency_address;
    }

    public function isEditableByStudent(): bool
    {
        return $this->status === LetterStatus::REVISION_NEEDED;
    }
}
