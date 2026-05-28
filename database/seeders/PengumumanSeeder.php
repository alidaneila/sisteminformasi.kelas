<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya insert jika tabel kosong
        if (DB::table('pengumuman')->count() > 0) {
            $this->command->info('⏩ Pengumuman sudah ada, skip.');
            return;
        }

        DB::table('pengumuman')->insert([
            [
                'judul'      => 'Jadwal UTS Semester Ganjil 2024/2025',
                'isi'        => 'UTS akan dilaksanakan pada tanggal 10-14 Desember 2024. Harap mempersiapkan diri dengan baik.',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'judul'      => 'Pengumpulan Tugas Besar Pemrograman Web',
                'isi'        => 'Tugas besar Pemrograman Web dikumpulkan paling lambat tanggal 15 Desember 2024 melalui LMS.',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'judul'      => 'Libur Hari Raya',
                'isi'        => 'Kegiatan perkuliahan diliburkan pada tanggal 25 Desember 2024 dalam rangka Hari Natal.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('✅ Pengumuman seeder berhasil.');
    }
}
