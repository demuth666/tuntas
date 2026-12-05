<?php

namespace Database\Seeders;

use App\Models\Agency;
use Illuminate\Database\Seeder;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $agencies = [
            [
                'name' => 'Dinas Sosial Kota',
                'type' => 'Dinas',
                'address' => 'Jl. Merdeka No. 12, Pusat Kota',
                'email' => 'sekretariat@dinsos.go.id',
                'phone' => '021-5550101',
            ],
            [
                'name' => 'Kantor Kecamatan Sukamaju',
                'type' => 'Kecamatan',
                'address' => 'Jl. Raya Sukamaju No. 45',
                'email' => 'pelayanan@kecamatan.go.id',
                'phone' => '021-5550102',
            ],
            [
                'name' => 'Pemerintah Desa Harapan Jaya',
                'type' => 'Desa',
                'address' => 'Jl. Balai Desa No. 03, Harapan Jaya',
                'email' => 'pemdes@harapanjaya.desa.id',
                'phone' => '021-5550103',
            ],
            [
                'name' => 'Badan Perencanaan Pembangunan Daerah (Bappeda)',
                'type' => 'Lembaga',
                'address' => 'Jl. Jenderal Sudirman Kav. 8',
                'email' => 'humas@bappeda.go.id',
                'phone' => '021-5550104',
            ],
            [
                'name' => 'Dinas Pemberdayaan Masyarakat dan Desa',
                'type' => 'Dinas',
                'address' => 'Jl. Diponegoro No. 27',
                'email' => 'info@dpmd.go.id',
                'phone' => '021-5550105',
            ],
        ];

        foreach ($agencies as $agency) {
            Agency::updateOrCreate(
                ['name' => $agency['name']],
                $agency
            );
        }
    }
}
