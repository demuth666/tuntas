<?php

namespace App\Enums;

enum LetterStatus: string
{
    case SUBMITTED = 'submitted';
    case VERIFYING = 'verifying';
    case REVISION_NEEDED = 'revision_needed';
    case PROCESSING = 'processing';
    case AWAITING_SIGNATURE = 'awaiting_signature';
    case READY_TO_SEND = 'ready_to_send';
    case SENT = 'sent';
    case ARCHIVED = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::SUBMITTED => 'Pengajuan Masuk',
            self::VERIFYING => 'Menunggu Verifikasi',
            self::REVISION_NEEDED => 'Perlu Perbaikan Data',
            self::PROCESSING => 'Sedang Diproses',
            self::AWAITING_SIGNATURE => 'Menunggu Pengesahan',
            self::READY_TO_SEND => 'Siap Dikirim',
            self::SENT => 'Sudah Dikirim',
            self::ARCHIVED => 'Selesai & Diarsipkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SUBMITTED => 'bg-slate-100 text-slate-700 border-slate-200',
            self::VERIFYING => 'bg-sky-100 text-sky-800 border-sky-200',
            self::REVISION_NEEDED => 'bg-amber-100 text-amber-800 border-amber-200',
            self::PROCESSING => 'bg-blue-100 text-blue-800 border-blue-200',
            self::AWAITING_SIGNATURE => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::READY_TO_SEND => 'bg-cyan-100 text-cyan-800 border-cyan-200',
            self::SENT => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::ARCHIVED => 'bg-[#0F2347] text-white border-[#0F2347]',
        };
    }

    public function dotColor(): string
    {
        return match ($this) {
            self::SUBMITTED => 'bg-[#6B7487]',
            self::VERIFYING, self::PROCESSING, self::AWAITING_SIGNATURE, self::READY_TO_SEND => 'bg-[#3B6AF5]',
            self::REVISION_NEEDED => 'bg-[#D97706]',
            self::SENT => 'bg-[#16A34A]',
            self::ARCHIVED => 'bg-[#0B1324]',
        };
    }
}
