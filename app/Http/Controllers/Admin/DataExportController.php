<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ViewExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DataExportController extends Controller
{
    public function download(string $type, string $format)
    {
        abort_unless(in_array($type, ['dokter', 'pasien', 'obat'], true), 404);
        abort_unless(in_array($format, ['excel', 'pdf'], true), 404);

        [$title, $headings, $rows] = $this->data($type);
        $filename = $type.'-'.now()->format('Ymd-His');

        if ($format === 'excel') {
            return Excel::download(new ViewExport($title, $headings, $rows), $filename.'.xlsx');
        }

        return Pdf::loadView('admin.export.pdf', compact('title', 'headings', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download($filename.'.pdf');
    }

    private function data(string $type): array
    {
        if ($type === 'dokter') {
            $records = User::where('role', 'dokter')->with('poli')->orderBy('nama')->get();

            return [
                'Data Dokter',
                ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'],
                $records->map(fn (User $user) => [
                    $user->nama,
                    $user->email,
                    $user->no_ktp,
                    $user->no_hp,
                    $user->alamat,
                    $user->poli?->nama_poli,
                ])->all(),
            ];
        }

        if ($type === 'pasien') {
            $records = User::where('role', 'pasien')->orderBy('nama')->get();

            return [
                'Data Pasien',
                ['Nama Pasien', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'No. RM'],
                $records->map(fn (User $user) => [
                    $user->nama,
                    $user->email,
                    $user->no_ktp,
                    $user->no_hp,
                    $user->alamat,
                    $user->no_rm,
                ])->all(),
            ];
        }

        $records = Obat::orderBy('nama_obat')->get();

        return [
            'Data Obat',
            ['Nama Obat', 'Kemasan', 'Stok', 'Harga'],
            $records->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kemasan,
                $obat->stok,
                $obat->harga,
            ])->all(),
        ];
    }
}
