<?php

namespace App\Enums;

enum ReceiptStatus: string
{
    case PENDING = 'pending';
    case RECEIVED = 'received';
    case NOT_RECEIVED = 'not_received';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Konfirmasi',
            self::RECEIVED => 'Sudah Diterima',
            self::NOT_RECEIVED => 'Belum Diterima',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'bg-slate-100 text-slate-700 border-slate-200',
            self::RECEIVED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::NOT_RECEIVED => 'bg-rose-100 text-rose-800 border-rose-200',
        };
    }

    public function dotColor(): string
    {
        return match ($this) {
            self::PENDING => 'bg-[#6B7487]',
            self::RECEIVED => 'bg-[#16A34A]',
            self::NOT_RECEIVED => 'bg-[#DC2626]',
        };
    }
}
