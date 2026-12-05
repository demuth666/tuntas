<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'letter_request_id',
    'file_name',
    'file_path',
    'file_type',
    'file_size',
])]
class LetterAttachment extends Model
{
    use HasFactory;

    public function letterRequest(): BelongsTo
    {
        return $this->belongsTo(LetterRequest::class);
    }
}
