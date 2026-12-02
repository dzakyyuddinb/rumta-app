<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            'biaya_pendaftaran' => (string) config('rumta.biaya_pendaftaran', 0),
            'biaya_spp' => '0',
            'bank_nama' => '',
            'bank_rekening' => '',
            'bank_atas_nama' => "Madrasah Diniyyah Roudhatul Muta'alimin",
            'wa_bendahara' => '',
            'instruksi_pembayaran' => 'Pembayaran dapat dilakukan melalui transfer ke rekening di atas atau tunai langsung kepada guru di Madrasah Diniyyah.',
        ];

        foreach ($defaults as $key => $value) {
            DB::table('settings')->insertOrIgnore([
                'key' => $key,
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
