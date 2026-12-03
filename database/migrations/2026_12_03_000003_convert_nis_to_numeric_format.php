<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah NIS lama berformat RM-YYYY-XXXX menjadi angka sambung YYYYXXXX (8–12 digit).
        $rows = DB::table('santris')
            ->whereNotNull('nis')
            ->where('nis', 'like', 'RM-%')
            ->orderBy('id')
            ->get(['id', 'nis']);

        foreach ($rows as $row) {
            if (preg_match('/^RM-(\d{4})-(\d+)$/', $row->nis, $m)) {
                $numeric = $m[1].str_pad((string) ((int) $m[2]), 4, '0', STR_PAD_LEFT);
                $seq = (int) $m[2];

                while (DB::table('santris')->where('nis', $numeric)->where('id', '!=', $row->id)->exists()) {
                    $seq++;
                    $numeric = $m[1].str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
                }

                DB::table('santris')->where('id', $row->id)->update(['nis' => $numeric]);
            }
        }
    }

    public function down(): void
    {
        // Biarkan NIS numerik tetap dipertahankan.
    }
};
