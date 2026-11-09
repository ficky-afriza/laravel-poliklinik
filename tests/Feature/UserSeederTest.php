<?php

namespace Tests\Feature;

use App\Models\Poli;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_accounts_are_seeded_idempotently_without_creating_manual_schedules(): void
    {
        $seeder = new UserSeeder;
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('poli', 1);
        $this->assertDatabaseCount('jadwal_periksa', 0);
        $this->assertDatabaseCount('daftar_poli', 0);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $dokter = User::where('email', 'dokter@gmail.com')->firstOrFail();
        $pasien = User::where('email', 'pasien@gmail.com')->firstOrFail();

        $this->assertTrue(Hash::check('admin', $admin->password));
        $this->assertTrue(Hash::check('dokter', $dokter->password));
        $this->assertTrue(Hash::check('pasien', $pasien->password));
        $this->assertNotNull($pasien->no_rm);
        $this->assertSame('Umum', Poli::findOrFail($dokter->id_poli)->nama_poli);

        $this->post(route('login.submit'), [
            'email' => $pasien->email,
            'password' => 'pasien',
        ])->assertRedirect(route('pasien.poli.index'));

        $this->assertAuthenticatedAs($pasien);
    }
}
