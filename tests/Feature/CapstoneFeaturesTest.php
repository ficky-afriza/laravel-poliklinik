<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class CapstoneFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_patient_sees_only_recent_registrations_and_can_open_completed_details(): void
    {
        $patient = User::factory()->create(['role' => 'pasien']);
        $anotherPatient = User::factory()->create(['role' => 'pasien']);
        [$doctor, $schedule] = $this->doctorAndSchedule();

        $completed = $this->registration($patient, $schedule, '2026-12-01', 1);
        $pending = $this->registration($patient, $schedule, '2026-12-08', 2);
        $completed->forceFill(['created_at' => '2026-11-29 10:00:00'])->save();
        $pending->forceFill(['created_at' => '2026-11-30 10:00:00'])->save();
        $this->registration($anotherPatient, $schedule, '2026-12-02', 3);

        $medicine = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Strip',
            'harga' => 12000,
            'stok' => 10,
        ]);
        $examination = Periksa::create([
            'id_daftar_poli' => $completed->id,
            'tgl_periksa' => '2026-12-01 10:00:00',
            'catatan' => 'Istirahat yang cukup',
            'biaya_periksa' => 162000,
        ]);
        DetailPeriksa::create([
            'id_periksa' => $examination->id,
            'id_obat' => $medicine->id,
        ]);

        $this->actingAs($patient)
            ->get(route('pasien.riwayat.index'))
            ->assertOk()
            ->assertSeeInOrder(['08/12/2026', '01/12/2026'])
            ->assertSee('Poli Umum')
            ->assertSee($doctor->nama)
            ->assertSee('01/12/2026')
            ->assertSee('Sudah diperiksa')
            ->assertSee('Menunggu pemeriksaan')
            ->assertSee(route('pasien.riwayat.show', $completed))
            ->assertDontSee(route('pasien.riwayat.show', $pending))
            ->assertDontSee($anotherPatient->nama);

        $this->get(route('pasien.riwayat.show', $completed))
            ->assertOk()
            ->assertSee('Istirahat yang cukup')
            ->assertSee('Paracetamol')
            ->assertSee('Rp 162.000');

        $this->get(route('pasien.riwayat.show', $pending))->assertNotFound();
        $this->actingAs($anotherPatient)
            ->get(route('pasien.riwayat.show', $completed))
            ->assertNotFound();
    }

    public function test_registration_uses_authenticated_patient_and_next_schedule_date(): void
    {
        $patient = User::factory()->create(['role' => 'pasien']);
        [, $schedule] = $this->doctorAndSchedule();
        $this->travelTo(now()->setDate(2026, 11, 30)->setTime(9, 0));

        $this->actingAs($patient)
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $schedule->dokter->id_poli,
                'id_jadwal' => $schedule->id,
                'id_pasien' => 99999,
                'keluhan' => 'Demam',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $patient->id,
            'id_jadwal' => $schedule->id,
            'tanggal_periksa' => '2026-11-30',
            'no_antrian' => 1,
        ]);

        $this->travelTo(now()->setDate(2026, 11, 30)->setTime(13, 0));
        $this->post(route('pasien.daftar.submit'), [
            'id_poli' => $schedule->dokter->id_poli,
            'id_jadwal' => $schedule->id,
            'keluhan' => 'Demam',
        ])->assertRedirect();

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $patient->id,
            'id_jadwal' => $schedule->id,
            'tanggal_periksa' => '2026-12-07',
            'no_antrian' => 2,
        ]);

        [$anotherDoctor, $anotherSchedule] = $this->doctorAndSchedule();
        $this->post(route('pasien.daftar.submit'), [
            'id_poli' => $anotherDoctor->id_poli,
            'id_jadwal' => $anotherSchedule->id,
            'keluhan' => 'Batuk',
        ])->assertRedirect();

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $patient->id,
            'id_jadwal' => $anotherSchedule->id,
            'no_antrian' => 3,
        ]);

        $this->travelBack();
    }

    public function test_registration_shows_a_localized_inline_error_when_schedule_is_missing(): void
    {
        $patient = User::factory()->create(['role' => 'pasien']);
        $poli = Poli::create([
            'nama_poli' => 'Poli Umum',
            'keterangan' => 'Pemeriksaan umum',
        ]);

        $this->actingAs($patient)
            ->from(route('pasien.daftar'))
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $poli->id,
                'keluhan' => 'Demam',
            ])
            ->assertRedirect(route('pasien.daftar'))
            ->assertSessionHasErrors([
                'id_jadwal' => 'Silakan pilih jadwal periksa.',
            ]);

        $this->get(route('pasien.daftar'))
            ->assertOk()
            ->assertSee('Silakan pilih jadwal periksa.');
    }

    public function test_all_roles_can_change_password_and_validation_errors_are_scoped(): void
    {
        foreach ([
            'admin' => 'Manajemen Poli',
            'dokter' => 'Jadwal Periksa',
            'pasien' => 'Pendaftaran Periksa',
        ] as $role => $expectedMenuItem) {
            $user = User::factory()->create([
                'role' => $role,
                'password' => 'old-password',
            ]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('Nama Lengkap')
                ->assertSee('Informasi Profil')
                ->assertSee('Ganti Password')
                ->assertSee('No. KTP')
                ->assertSee('Keluar')
                ->assertSee($expectedMenuItem);

            $this->get(route('profile.edit', ['tab' => 'password']))
                ->assertOk()
                ->assertSee('Password Lama')
                ->assertSee('Password Baru')
                ->assertSee('Konfirmasi Password Baru');

            $this->put(route('profile.password.update'), [
                'current_password' => 'old-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])->assertRedirect(route('profile.edit', ['tab' => 'password']))
                ->assertSessionHas('success', 'Password berhasil diperbarui.');

            $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        }

        $this->put(route('profile.password.update'), [
            'current_password' => 'incorrect',
            'password' => 'new-password',
            'password_confirmation' => 'does-not-match',
        ])->assertSessionHasErrors(['current_password', 'password_confirmation']);
    }

    public function test_user_can_update_profile_details_without_changing_role(): void
    {
        $user = User::factory()->create([
            'role' => 'pasien',
            'nama' => 'Nama Lama',
            'email' => 'lama@example.test',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Baru',
                'no_ktp' => '1234567890123456',
                'email' => 'baru@example.test',
                'no_hp' => '08123456789',
                'alamat' => 'Jl. Sehat No. 1',
                'role' => 'admin',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nama' => 'Nama Baru',
            'no_ktp' => '1234567890123456',
            'email' => 'baru@example.test',
            'no_hp' => '08123456789',
            'alamat' => 'Jl. Sehat No. 1',
            'role' => 'pasien',
        ]);
    }

    public function test_profile_update_rejects_an_email_used_by_another_user(): void
    {
        $user = User::factory()->create(['nama' => 'Nama Lama']);
        $otherUser = User::factory()->create(['email' => 'dipakai@example.test']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Tidak tersimpan',
                'no_ktp' => '1234567890123456',
                'email' => $otherUser->email,
            ])
            ->assertSessionHasErrors(['email']);

        $this->assertSame('Nama Lama', $user->fresh()->nama);
    }

    public function test_user_can_update_profile_when_no_ktp_is_not_set_yet(): void
    {
        $user = User::factory()->create([
            'nama' => 'Nama Lama',
            'no_ktp' => null,
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'nama' => 'Nama Diperbarui',
                'email' => $user->email,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nama' => 'Nama Diperbarui',
            'no_ktp' => null,
        ]);
    }

    public function test_admin_can_export_all_three_management_datasets_as_excel_and_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->doctorAndSchedule();
        User::factory()->create(['role' => 'pasien']);
        Obat::create([
            'nama_obat' => 'Vitamin C',
            'kemasan' => 'Botol',
            'harga' => 25000,
            'stok' => 12,
        ]);

        $this->actingAs($admin);

        foreach (['dokter', 'pasien', 'obat'] as $type) {
            $excelResponse = $this->get(route('admin.export', ['type' => $type, 'format' => 'excel']))
                ->assertOk()
                ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

            if ($type === 'obat') {
                $path = tempnam(sys_get_temp_dir(), 'poliklinik-export-');

                try {
                    file_put_contents($path, $excelResponse->streamedContent());
                    $sheet = IOFactory::load($path)->getActiveSheet();

                    $this->assertSame('Data Obat', $sheet->getCell('A1')->getValue());
                    $this->assertSame('Nama Obat', $sheet->getCell('A2')->getValue());
                    $this->assertSame('Vitamin C', $sheet->getCell('A3')->getValue());
                    $this->assertSame(12, $sheet->getCell('C3')->getValue());
                    $this->assertTrue($sheet->getStyle('A1')->getFont()->getBold());
                    $this->assertSame('ffe8edf5', strtolower($sheet->getStyle('A2')->getFill()->getStartColor()->getARGB()));
                } finally {
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            $this->get(route('admin.export', ['type' => $type, 'format' => 'pdf']))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        }
    }

    public function test_admin_can_create_medicine_with_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('obat.store'), [
                'nama_obat' => 'Amoxicillin',
                'kemasan' => 'Strip',
                'harga' => 18000,
                'stok' => 25,
            ])
            ->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Amoxicillin',
            'stok' => 25,
        ]);
    }

    private function doctorAndSchedule(): array
    {
        $poli = Poli::create([
            'nama_poli' => 'Poli Umum',
            'keterangan' => 'Pemeriksaan umum',
        ]);
        $doctor = User::factory()->create([
            'role' => 'dokter',
            'nama' => 'Dokter Uji',
            'id_poli' => $poli->id,
        ]);
        $schedule = JadwalPeriksa::create([
            'id_dokter' => $doctor->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        return [$doctor, $schedule];
    }

    private function registration(User $patient, JadwalPeriksa $schedule, string $date, int $queue): DaftarPoli
    {
        return DaftarPoli::create([
            'id_pasien' => $patient->id,
            'id_jadwal' => $schedule->id,
            'keluhan' => 'Keluhan uji',
            'no_antrian' => $queue,
            'tanggal_periksa' => $date,
        ]);
    }
}
