<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jadwal_kuliah')->truncate();

        $jadwal = [
            ['hari' => 'Senin',  'jam' => '07:00-08:40', 'mata_kuliah' => 'Basis Data Lanjut',                             'dosen' => 'Asmunin',                  'ruang' => 'K20104'],
            ['hari' => 'Senin',  'jam' => '08:40-10:20', 'mata_kuliah' => 'Praktikum Basis Data Lanjut',                   'dosen' => 'Asmunin',                  'ruang' => 'K20104'],
            ['hari' => 'Senin',  'jam' => '14:40-16:20', 'mata_kuliah' => 'Pemrograman Berorientasi Objek',                 'dosen' => 'Binti Kholifah',           'ruang' => 'K20103'],
            ['hari' => 'Senin',  'jam' => '16:20-18:00', 'mata_kuliah' => 'Praktikum Pemrograman Berorientasi Objek',       'dosen' => 'Binti Kholifah',           'ruang' => 'K20103'],
            ['hari' => 'Selasa', 'jam' => '14:40-16:20', 'mata_kuliah' => 'Pemrograman Game',                              'dosen' => 'Dodik Arwin Dermawan',     'ruang' => 'Lab Komputer'],
            ['hari' => 'Selasa', 'jam' => '16:20-18:00', 'mata_kuliah' => 'Praktikum Pemrograman Game',                    'dosen' => 'Dodik Arwin Dermawan',     'ruang' => 'Lab Komputer'],
            ['hari' => 'Rabu',   'jam' => '13:00-15:30', 'mata_kuliah' => 'Kecerdasan Buatan',                             'dosen' => 'Salamun Rohman Nudin',     'ruang' => 'K20103'],
            ['hari' => 'Kamis',  'jam' => '07:00-08:40', 'mata_kuliah' => 'Analisis dan Disain Perangkat Lunak',            'dosen' => 'M. Adamu Islam Mashuri',   'ruang' => 'K20104'],
            ['hari' => 'Kamis',  'jam' => '08:40-09:30', 'mata_kuliah' => 'Praktikum ADPL',                                'dosen' => 'M. Adamu Islam Mashuri',   'ruang' => 'K20104'],
            ['hari' => 'Kamis',  'jam' => '10:20-12:00', 'mata_kuliah' => 'Pemrograman Web',                               'dosen' => 'Faris Abdi El Hakim',      'ruang' => 'K20105'],
            ['hari' => 'Kamis',  'jam' => '13:00-14:40', 'mata_kuliah' => 'Praktikum Pemrograman Web',                     'dosen' => 'Faris Abdi El Hakim',      'ruang' => 'K20105'],
        ];

        DB::table('jadwal_kuliah')->insert($jadwal);

        $this->command->info('✅ Jadwal kuliah berhasil di-seed.');
    }
}
