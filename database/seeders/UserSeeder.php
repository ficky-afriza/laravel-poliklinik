<?php

namespace Database\Seeders;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $poli = Poli::updateOrCreate(
            ['nama_poli' => 'Umum'],
            ['keterangan' => 'Poli pelayanan kesehatan umum.']
        );

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin',
                'password' => Hash::make('admin'),
                'role' => 'admin',
            ]
        );

        $dokter = User::updateOrCreate(
            ['email' => 'dokter@gmail.com'],
            [
                'nama' => 'Dokter',
                'password' => Hash::make('dokter'),
                'role' => 'dokter',
                'id_poli' => $poli->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pasien@gmail.com'],
            [
                'nama' => 'Pasien',
                'no_rm' => date('Ym').'-001',
                'password' => Hash::make('pasien'),
                'role' => 'pasien',
            ]
        );
    }
}
