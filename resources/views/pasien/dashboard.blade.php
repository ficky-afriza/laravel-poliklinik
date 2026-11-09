@php
    $daftarPoli = \App\Models\DaftarPoli::with(['jadwalPeriksa.dokter', 'periksas'])
        ->where('id_pasien', Auth::id())
        ->orderByDesc('created_at')
        ->get();
@endphp

<x-partials.layout.app title="Pasien Dashboard">
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-slate-800">Halo Selamat Datang Pasien</h1>

        <div class="card bg-white shadow-sm border border-slate-200">
            <div class="card-body p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-slate-800">Data Pendaftaran Poli</h2>
                    <a href="{{ route('pasien.daftar') }}" class="btn btn-primary btn-sm">
                        Daftar Poli
                    </a>
                </div>

                @if ($daftarPoli->isEmpty())
                    <div class="alert alert-info">
                        <span>Belum ada data pendaftaran poli.</span>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table w-full">
                            <thead>
                                <tr>
                                    <th>No. Antrian</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Dokter</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($daftarPoli as $item)
                                    <tr>
                                        <td>{{ $item->no_antrian }}</td>
                                        <td>{{ $item->jadwalPeriksa->hari ?? '-' }}</td>
                                        <td>
                                            {{ $item->jadwalPeriksa->jam_mulai ?? '--:--' }} -
                                            {{ $item->jadwalPeriksa->jam_selesai ?? '--:--' }}
                                        </td>
                                        <td>
                                            {{ $item->jadwalPeriksa->dokter->nama ?? 'Dokter belum ditentukan' }}
                                        </td>
                                        <td>{{ $item->keluhan ?: '-' }}</td>
                                        <td>
                                            @if ($item->periksas->isNotEmpty())
                                                <span class="badge badge-success">Selesai</span>
                                            @else
                                                <span class="badge badge-warning">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-partials.layout.app>