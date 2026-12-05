<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $dinsos = Agency::where('name', 'Dinas Sosial Kota')->first();
        $kecamatan = Agency::where('name', 'Kantor Kecamatan Sukamaju')->first();

        $users = [
            [
                'email' => 'admin@fisip.ac.id',
                'name' => 'Admin Akademik FISIP',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
                'nim' => null,
                'prodi' => null,
                'phone' => '081200000001',
                'agency_id' => null,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'mahasiswa@fisip.ac.id',
                'name' => 'Nadia Putri Rahmawati',
                'password' => Hash::make('password'),
                'role' => UserRole::MAHASISWA,
                'nim' => '22011001',
                'prodi' => 'Ilmu Administrasi Publik',
                'phone' => '081234567801',
                'agency_id' => null,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'mahasiswa2@fisip.ac.id',
                'name' => 'Rizky Pratama Wijaya',
                'password' => Hash::make('password'),
                'role' => UserRole::MAHASISWA,
                'nim' => '22011002',
                'prodi' => 'Ilmu Komunikasi',
                'phone' => '081234567802',
                'agency_id' => null,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'instansi@dinsos.go.id',
                'name' => 'Operator Dinas Sosial Kota',
                'password' => Hash::make('password'),
                'role' => UserRole::INSTANSI,
                'nim' => null,
                'prodi' => null,
                'phone' => '081200000101',
                'agency_id' => $dinsos?->id,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'instansi@kecamatan.go.id',
                'name' => 'Operator Kecamatan Sukamaju',
                'password' => Hash::make('password'),
                'role' => UserRole::INSTANSI,
                'nim' => null,
                'prodi' => null,
                'phone' => '081200000102',
                'agency_id' => $kecamatan?->id,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
