<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->index('id_jadwal');
            $table->dropUnique(['id_jadwal', 'no_antrian']);
        });

        $nomorAntrian = 1;
        DB::table('daftar_poli')
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id')
            ->each(function ($pendaftaranId) use (&$nomorAntrian) {
                DB::table('daftar_poli')
                    ->where('id', $pendaftaranId)
                    ->update(['no_antrian' => $nomorAntrian++]);
            });

        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->unique('no_antrian');
        });
    }

    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->dropUnique(['no_antrian']);
            $table->unique(['id_jadwal', 'no_antrian']);
            $table->dropIndex(['id_jadwal']);
        });
    }
};
