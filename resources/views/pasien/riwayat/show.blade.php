<x-partials.layout.app title="Detail Riwayat Pemeriksaan">
    @php
        $pendaftaran = $periksa->daftarPoli;
        $dokter = $pendaftaran->jadwalPeriksa?->dokter;
    @endphp

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
           class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Riwayat Pemeriksaan</h2>
    </div>

    <div class="space-y-5">
        <section class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body">
                <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
                <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500">Poli</dt><dd class="font-semibold">{{ $dokter?->poli?->nama_poli ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Dokter</dt><dd class="font-semibold">{{ $dokter?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Tanggal jadwal</dt><dd>{{ \Carbon\Carbon::parse($pendaftaran->tanggal_periksa ?? $periksa->tgl_periksa)->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-slate-500">Nomor antrian</dt><dd>{{ $pendaftaran->no_antrian }}</dd></div>
                </dl>
            </div>
        </section>

        <section class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body">
                <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                <p class="text-sm text-slate-600 whitespace-pre-line">{{ $periksa->catatan ?: 'Tidak ada catatan.' }}</p>
            </div>
        </section>

        <section class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <h3 class="px-6 pt-6 font-bold text-slate-800">Daftar Obat</h3>
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr><th class="px-6 py-3">Nama Obat</th><th class="px-6 py-3">Harga</th></tr>
                        </thead>
                        <tbody>
                            @forelse($periksa->detailPeriksas as $detail)
                                <tr>
                                    <td class="px-6 py-3">{{ $detail->obat?->nama_obat ?? '-' }}</td>
                                    <td class="px-6 py-3">Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="px-6 py-5 text-slate-400">Tidak ada obat yang diresepkan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body flex-row items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya</span>
                <span class="text-2xl font-bold text-[#2d4499]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</span>
            </div>
        </section>
    </div>
</x-partials.layout.app>
