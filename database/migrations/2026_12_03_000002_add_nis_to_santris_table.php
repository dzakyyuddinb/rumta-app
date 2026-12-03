<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('nis', 30)->nullable()->unique()->after('user_id');
            $table->timestamp('nis_diterbitkan_pada')->nullable()->after('nis');
        });

        // Terbitkan NIS untuk santri lama yang sudah berstatus lanjut dan lunas pendaftaran.
        $paidSantris = DB::table('payments')
            ->join('santris', 'santris.id', '=', 'payments.santri_id')
            ->where('payments.jenis', 'pendaftaran')
            ->where('payments.status', 'lunas')
            ->where('santris.status', 'lanjut')
            ->whereNull('santris.nis')
            ->orderBy('payments.diverifikasi_pada')
            ->orderBy('santris.id')
            ->select('santris.id', 'payments.diverifikasi_pada', 'payments.tanggal_bayar', 'payments.updated_at')
            ->get();

        $seqByYear = [];
        foreach ($paidSantris as $row) {
            $issuedAt = $row->diverifikasi_pada ?? $row->tanggal_bayar ?? $row->updated_at ?? now();
            $year = date('Y', strtotime((string) $issuedAt));
            $seqByYear[$year] = ($seqByYear[$year] ?? 0) + 1;

            DB::table('santris')->where('id', $row->id)->update([
                'nis' => $year.str_pad((string) $seqByYear[$year], 4, '0', STR_PAD_LEFT),
                'nis_diterbitkan_pada' => $issuedAt,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['nis', 'nis_diterbitkan_pada']);
        });
    }
};
