<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tasks')->truncate();

        DB::table('tasks')->insert([
            [
                'user_nim'     => '24091397107',
                'title'        => 'PROJEK UAS PEMROGRAMAN WEB',
                'description'  => 'Membuat website terkoneksi dengan database serta terdapat authentication dan authorization',
                'deadline'     => '2025-12-15',
                'priority'     => 'high',
                'completed'    => 0,
                'completed_at' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'user_nim'     => '24091397107',
                'title'        => 'PROJEK UAS ADPL',
                'description'  => 'Membuat dokumen Software Requirement Specification (SRS) dari software yang sedang dirancang',
                'deadline'     => '2025-12-15',
                'priority'     => 'medium',
                'completed'    => 1,
                'completed_at' => '2025-11-29 15:38:40',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'user_nim'     => '24091397107',
                'title'        => 'PROJEK UAS PEMROGRAMAN BERORIENTASI OBJEK',
                'description'  => 'Membuat website berbasis pygame atau tkinter dengan mengimplementasikan OOP',
                'deadline'     => '2025-12-15',
                'priority'     => 'high',
                'completed'    => 0,
                'completed_at' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'user_nim'     => '24091397138',
                'title'        => 'UAS Pemweb',
                'description'  => 'Membuat website',
                'deadline'     => '2025-12-15',
                'priority'     => 'medium',
                'completed'    => 0,
                'completed_at' => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

        $this->command->info('✅ Task seeder berhasil.');
    }
}
