<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['username' => 'aprina.samita', 'email' => 'aprinasamita.guru@gmail.com'],
            ['username' => 'fajar.asy', 'email' => 'fajarasywicaksono@gmail.com'],
            ['username' => 'lalu.sultana', 'email' => 'lalusultana.guru@gmail.com'],
            ['username' => 'm.alfa', 'email' => 'muhammadalfa.guru@gmail.com'],
            ['username' => 'nadia.putri', 'email' => 'nadiaputri.guru@gmail.com'],
            ['username' => 'rahmat.h', 'email' => 'rahmat.guru@gmail.com'],
            ['username' => 'siti.aminah', 'email' => 'sitiaminah.guru@gmail.com'],
            ['username' => 'Nurlaila', 'email' => 'Nurlaila.guru@gmail.com'],
            ['username' => 'Devi.pusparina', 'email' => 'Devipus.guru@gmail.com'],
            ['username' => 'Maulida', 'email' => 'Maulida.guru@gmail.com'],
        ];

        DB::transaction(function () use ($users) {

            foreach ($users as $index => $data) {
                User::where('id', $index + 1)->update([
                    'username' => 'temp_user_' . ($index + 1),
                    'email' => 'temp_user_' . ($index + 1) . '@example.invalid',
                ]);
            }

            foreach ($users as $index => $data) {
                User::where('id', $index + 1)->update([
                    'name' => $data['username'],
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => Hash::make('Waladun#2026'),
                    'role' => 'Guru',
                ]);
            }
        });

        User::updateOrCreate(
            ['username' => 'admin.tu'],
            [
                'name' => 'Admin TU',
                'email' => 'admin.tu@smpswaladunsholeh.local',
                'password' => Hash::make('Waladun#2026'),
                'role' => 'Kepala TU',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kepala.sekolah'],
            [
                'name' => 'Kepala Sekolah',
                'email' => 'kepala.sekolah@smpswaladunsholeh.local',
                'password' => Hash::make('Waladun#2026'),
                'role' => 'Kepala Sekolah',
            ]
        );
    }
}