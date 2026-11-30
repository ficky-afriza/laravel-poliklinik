<x-partials.layout.app title="Riwayat Pendaftaran">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
        <p class="mt-1 text-sm text-slate-500">Daftar kunjungan Anda, dari yang terbaru.</p>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftaran as $item)
                            @php($dokter = $item->jadwalPeriksa?->dokter)
                            <tr>
                                <td class="px-6 py-4">{{ $dokter?->poli?->nama_poli ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $dokter?->nama ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($item->tanggal_periksa ?? $item->created_at)->format('d/m/Y') }}
                                    <span class="block text-xs text-slate-500">
                                        {{ $item->jadwalPeriksa?->hari ?? '-' }}
                                        {{ $item->jadwalPeriksa?->jam_mulai ?? '' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $item->no_antrian }}</td>
                                <td class="px-6 py-4">
                                    @if($item->periksas->isNotEmpty())
                                        <span class="badge badge-success">Sudah diperiksa</span>
                                    @else
                                        <span class="badge badge-warning">Menunggu pemeriksaan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($item->periksas->isNotEmpty())
                                        <a href="{{ route('pasien.riwayat.show', $item) }}"
                                           class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14 text-slate-400">
                                    Belum ada riwayat pendaftaran poli.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-partials.layout.app>
