<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('bukti_mime', 60)->nullable()->after('bukti_transfer');
            $table->longText('bukti_data')->nullable()->after('bukti_mime');
        });

        // Pindahkan file bukti lama yang masih ada di disk lokal ke database agar permanen.
        $rows = DB::table('payments')
            ->whereNotNull('bukti_transfer')
            ->whereNull('bukti_data')
            ->get(['id', 'bukti_transfer']);

        foreach ($rows as $row) {
            if (! str_starts_with($row->bukti_transfer, 'db:') && Storage::disk('public')->exists($row->bukti_transfer)) {
                $binary = Storage::disk('public')->get($row->bukti_transfer);
                $mime = Storage::disk('public')->mimeType($row->bukti_transfer) ?: 'image/jpeg';

                DB::table('payments')->where('id', $row->id)->update([
                    'bukti_mime' => $mime,
                    'bukti_data' => base64_encode($binary),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['bukti_mime', 'bukti_data']);
        });
    }
};
