<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->where('key', 'bank_atas_nama')
            ->where('value', "Yayasan Roudhatul Muta'alimin")
            ->update(['value' => "Madrasah Diniyyah Roudhatul Muta'alimin"]);

        DB::table('settings')
            ->where('key', 'instruksi_pembayaran')
            ->where('value', 'like', '%di yayasan.%')
            ->update([
                'value' => 'Pembayaran dapat dilakukan melalui transfer ke rekening di atas atau tunai langsung kepada guru di Madrasah Diniyyah.',
            ]);
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan.
    }
};
