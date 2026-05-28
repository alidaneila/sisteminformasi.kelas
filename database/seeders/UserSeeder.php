<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password default: "password" (bcrypt)
        $defaultPassword = Hash::make('password');

        $mahasiswa = [
            ['nim' => '24091397105', 'name' => 'Muhammad Ikbar Nur Irsyad',             'email' => '24091397105@mhs.unesa.ac.id'],
            ['nim' => '24091397106', 'name' => 'Muhammad Ibnu Tsalits',                 'email' => '24091397106@mhs.unesa.ac.id'],
            ['nim' => '24091397107', 'name' => 'Shevi Kusuma Wardani',                  'email' => '24091397107@mhs.unesa.ac.id'],
            ['nim' => '24091397108', 'name' => 'Janatul Fitri',                         'email' => '24091397108@mhs.unesa.ac.id'],
            ['nim' => '24091397109', 'name' => 'Nuria Fatih Annisa',                    'email' => '24091397109@mhs.unesa.ac.id'],
            ['nim' => '24091397110', 'name' => 'Fikro Nabila',                          'email' => '24091397110@mhs.unesa.ac.id'],
            ['nim' => '24091397112', 'name' => 'Sindy Febriana',                        'email' => '24091397112@mhs.unesa.ac.id'],
            ['nim' => '24091397113', 'name' => 'Septiana Dwi Lestari',                  'email' => '24091397113@mhs.unesa.ac.id'],
            ['nim' => '24091397115', 'name' => 'Risqon Abdy Pratama',                   'email' => '24091397115@mhs.unesa.ac.id'],
            ['nim' => '24091397117', 'name' => 'Fitrya Chalifatus Zahro',               'email' => '24091397117@mhs.unesa.ac.id'],
            ['nim' => '24091397118', 'name' => 'Agnesia Hega Putri',                    'email' => '24091397118@mhs.unesa.ac.id'],
            ['nim' => '24091397119', 'name' => 'Zaldi Putra Pradani',                   'email' => '24091397119@mhs.unesa.ac.id'],
            ['nim' => '24091397120', 'name' => 'El Syifa Sawitri',                      'email' => '24091397120@mhs.unesa.ac.id'],
            ['nim' => '24091397122', 'name' => 'Tesalonika Agri Uli Elisabeth Hutajulu','email' => '24091397122@mhs.unesa.ac.id'],
            ['nim' => '24091397123', 'name' => 'Anggun Amaylia Abdillah',               'email' => '24091397123@mhs.unesa.ac.id'],
            ['nim' => '24091397125', 'name' => 'Anatoly Aquila Katimin',                'email' => '24091397125@mhs.unesa.ac.id'],
            ['nim' => '24091397126', 'name' => 'Allen Deviana Ayu',                     'email' => '24091397126@mhs.unesa.ac.id'],
            ['nim' => '24091397127', 'name' => 'Nur Isma Ulaiyah',                      'email' => '24091397127@mhs.unesa.ac.id'],
            ['nim' => '24091397128', 'name' => 'Alida Nayla Faizah',                    'email' => '24091397128@mhs.unesa.ac.id'],
            ['nim' => '24091397129', 'name' => 'Firman Ardiansyah',                     'email' => '24091397129@mhs.unesa.ac.id'],
            ['nim' => '24091397131', 'name' => 'Naufal Ihsan Awari',                    'email' => '24091397131@mhs.unesa.ac.id'],
            ['nim' => '24091397134', 'name' => 'Pramudya Danish Ersyandi',              'email' => '24091397134@mhs.unesa.ac.id'],
            ['nim' => '24091397135', 'name' => 'Muhammad Musonnif Aminuddin',           'email' => '24091397135@mhs.unesa.ac.id'],
            ['nim' => '24091397136', 'name' => 'Alifah Nurul Fitriyani',                'email' => '24091397136@mhs.unesa.ac.id'],
            ['nim' => '24091397137', 'name' => 'Syafira Aulia Hidayat',                 'email' => '24091397137@mhs.unesa.ac.id'],
            ['nim' => '24091397138', 'name' => 'Aditya Nur Firmansyah',                 'email' => '24091397138@mhs.unesa.ac.id'],
        ];

        foreach ($mahasiswa as $m) {
            DB::table('users')->updateOrInsert(
                ['nim' => $m['nim']],
                [
                    'nim'        => $m['nim'],
                    'name'       => $m['name'],
                    'email'      => $m['email'],
                    'password'   => $defaultPassword,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('✅ ' . count($mahasiswa) . ' user berhasil di-seed.');
    }
}
