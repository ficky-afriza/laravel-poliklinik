<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('jadwal_periksa')->orderBy('id')->pluck('id')->each(function ($jadwalId) {
            $nomorAntrian = 1;

            DB::table('daftar_poli')
                ->where('id_jadwal', $jadwalId)
                ->orderBy('created_at')
                ->orderBy('id')
                ->pluck('id')
                ->each(function ($pendaftaranId) use (&$nomorAntrian) {
                    DB::table('daftar_poli')
                        ->where('id', $pendaftaranId)
                        ->update(['no_antrian' => $nomorAntrian++]);
                });
        });

        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->unique(['id_jadwal', 'no_antrian']);
        });
    }

    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->dropUnique(['id_jadwal', 'no_antrian']);
        });
    }
};
