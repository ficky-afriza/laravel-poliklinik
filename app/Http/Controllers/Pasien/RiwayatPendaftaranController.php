<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas',
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('pasien.riwayat.index', compact('pendaftaran'));
    }

    public function show(DaftarPoli $daftarPoli)
    {
        abort_unless((int) $daftarPoli->id_pasien === (int) Auth::id(), 404);

        $periksa = $daftarPoli->periksas()
            ->with(['detailPeriksas.obat', 'daftarPoli.jadwalPeriksa.dokter.poli'])
            ->latest('tgl_periksa')
            ->firstOrFail();

        return view('pasien.riwayat.show', compact('periksa'));
    }
}
