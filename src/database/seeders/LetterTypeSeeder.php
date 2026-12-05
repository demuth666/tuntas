<?php

namespace Database\Seeders;

use App\Models\LetterType;
use Illuminate\Database\Seeder;

class LetterTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => 'OBS',
                'name' => 'Surat Izin Observasi',
                'description' => 'Surat pengantar resmi bagi mahasiswa yang melaksanakan observasi lapangan atau pra-penelitian mata kuliah.',
                'is_active' => true,
            ],
            [
                'code' => 'PNL',
                'name' => 'Surat Izin Penelitian',
                'description' => 'Surat izin pengumpulan data primer/sekunder untuk penyusunan skripsi, tugas akhir, atau riset mahasiswa.',
                'is_active' => true,
            ],
            [
                'code' => 'PNG',
                'name' => 'Surat Pengantar Kegiatan / Magang',
                'description' => 'Surat pengantar resmi untuk pengajuan praktik kerja lapangan, magang, atau program pengabdian masyarakat.',
                'is_active' => true,
            ],
            [
                'code' => 'WWN',
                'name' => 'Surat Permohonan Wawancara',
                'description' => 'Surat permohonan audiensi atau wawancara dengan narasumber di instansi pemerintahan maupun lembaga mitra.',
                'is_active' => true,
            ],
            [
                'code' => 'KJT',
                'name' => 'Surat Kunjungan Akademik',
                'description' => 'Surat permohonan kunjungan studi lapangan kelas atau himpunan mahasiswa FISIP ke instansi eksternal.',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            LetterType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}
