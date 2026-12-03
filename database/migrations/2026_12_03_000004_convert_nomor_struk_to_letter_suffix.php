<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $letters = str_split('ABCDEFGHJKLMNPQRSTUVWXYZ');
        $count = count($letters);

        $rows = DB::table('payments')
            ->whereNotNull('nomor_struk')
            ->orderBy('id')
            ->get(['id', 'nomor_struk']);

        foreach ($rows as $row) {
            if (! preg_match('/^RM-(\d{6})-\d+$/', $row->nomor_struk, $m)) {
                continue;
            }

            $ym = $m[1];
            do {
                $pool = $letters;
                $suffix = '';
                for ($i = 0; $i < 4; $i++) {
                    $idx = random_int($i, $count - 1);
                    [$pool[$i], $pool[$idx]] = [$pool[$idx], $pool[$i]];
                    $suffix .= $pool[$i];
                }
                $candidate = sprintf('RM-%s-%s', $ym, $suffix);
            } while (DB::table('payments')->where('nomor_struk', $candidate)->exists());

            DB::table('payments')->where('id', $row->id)->update(['nomor_struk' => $candidate]);
        }
    }

    public function down(): void
    {
        // Biarkan nomor struk huruf unik tetap dipertahankan.
    }
};
