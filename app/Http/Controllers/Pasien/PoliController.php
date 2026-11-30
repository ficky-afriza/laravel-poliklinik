<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'required|string',
        ], [
            'id_poli.required' => 'Silakan pilih poli.',
            'id_poli.exists' => 'Poli yang dipilih tidak tersedia.',
            'id_jadwal.required' => 'Silakan pilih jadwal periksa.',
            'id_jadwal.exists' => 'Jadwal periksa yang dipilih tidak tersedia.',
            'keluhan.required' => 'Keluhan wajib diisi.',
        ]);

        $jadwal = JadwalPeriksa::whereKey($validated['id_jadwal'])
            ->whereHas('dokter', function ($query) use ($validated) {
                $query->where('id_poli', $validated['id_poli']);
            })
            ->first();

        if (! $jadwal) {
            return back()
                ->withErrors(['id_jadwal' => 'Jadwal tidak sesuai dengan poli yang dipilih.'])
                ->withInput();
        }

        $weekday = [
            'Senin' => Carbon::MONDAY,
            'Selasa' => Carbon::TUESDAY,
            'Rabu' => Carbon::WEDNESDAY,
            'Kamis' => Carbon::THURSDAY,
            'Jumat' => Carbon::FRIDAY,
            'Sabtu' => Carbon::SATURDAY,
            'Minggu' => 7,
        ][$jadwal->hari];

        $tanggalPeriksa = Carbon::today();
        $daysUntilSchedule = ($weekday - $tanggalPeriksa->dayOfWeekIso + 7) % 7;
        if ($daysUntilSchedule === 0 && now()->format('H:i:s') >= $jadwal->jam_selesai) {
            $daysUntilSchedule = 7;
        }
        $tanggalPeriksa->addDays($daysUntilSchedule);

        DB::transaction(function () use ($jadwal, $tanggalPeriksa, $validated) {
            JadwalPeriksa::query()->orderBy('id')->lockForUpdate()->firstOrFail();
            $nomorAntrian = (DaftarPoli::max('no_antrian') ?? 0) + 1;

            DaftarPoli::create([
                'id_pasien' => Auth::id(),
                'id_jadwal' => $jadwal->id,
                'keluhan' => $validated['keluhan'],
                'no_antrian' => $nomorAntrian,
                'tanggal_periksa' => $tanggalPeriksa->toDateString(),
            ]);
        });

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}
