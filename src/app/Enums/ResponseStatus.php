<?php

namespace App\Enums;

enum ResponseStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case NEEDS_INFO = 'needs_info';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Respons',
            self::IN_PROGRESS => 'Sedang Diproses Instansi',
            self::APPROVED => 'Disetujui',
            self::REJECTED => 'Ditolak',
            self::NEEDS_INFO => 'Perlu Informasi Tambahan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'bg-slate-100 text-slate-700 border-slate-200',
            self::IN_PROGRESS => 'bg-blue-100 text-blue-800 border-blue-200',
            self::APPROVED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::REJECTED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::NEEDS_INFO => 'bg-amber-100 text-amber-800 border-amber-200',
        };
    }

    public function dotColor(): string
    {
        return match ($this) {
            self::PENDING => 'bg-[#6B7487]',
            self::IN_PROGRESS => 'bg-[#3B6AF5]',
            self::APPROVED => 'bg-[#16A34A]',
            self::REJECTED => 'bg-[#DC2626]',
            self::NEEDS_INFO => 'bg-[#D97706]',
        };
    }
}
