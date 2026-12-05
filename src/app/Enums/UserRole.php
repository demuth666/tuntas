<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case MAHASISWA = 'mahasiswa';
    case INSTANSI = 'instansi';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin Fakultas',
            self::MAHASISWA => 'Mahasiswa',
            self::INSTANSI => 'Instansi Eksternal',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ADMIN => 'bg-[#0F2347] text-white border-[#0F2347]',
            self::MAHASISWA => 'bg-blue-100 text-blue-900 border-blue-200',
            self::INSTANSI => 'bg-sky-100 text-sky-900 border-sky-200',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::ADMIN => 'admin.dashboard',
            self::MAHASISWA => 'mahasiswa.dashboard',
            self::INSTANSI => 'instansi.dashboard',
        };
    }
}
