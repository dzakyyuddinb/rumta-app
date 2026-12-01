<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('jenis', 20)->default('pendaftaran')->after('santri_id');
            $table->string('periode', 7)->nullable()->after('jenis');
            $table->string('nomor_struk', 40)->nullable()->unique()->after('periode');
            $table->string('metode', 20)->nullable()->after('jumlah');
            $table->text('catatan')->nullable()->after('bukti_transfer');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('tanggal_bayar')->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');
        });

        // Ubah kolom status agar mendukung status 'ditolak' secara portabel (MySQL & SQLite).
        Schema::table('payments', function (Blueprint $table) {
            $table->string('status', 30)->default('belum_bayar')->change();
        });

        // Isi nomor struk untuk pembayaran lama yang sudah berstatus lunas.
        $lunasPayments = DB::table('payments')->where('status', 'lunas')->whereNull('nomor_struk')->get();
        foreach ($lunasPayments as $p) {
            $date = $p->tanggal_bayar ? date('Ym', strtotime($p->tanggal_bayar)) : date('Ym');
            DB::table('payments')->where('id', $p->id)->update([
                'nomor_struk' => sprintf('RM-%s-%04d', $date, $p->id),
                'metode' => $p->bukti_transfer ? 'transfer' : 'tunai',
                'diverifikasi_pada' => $p->updated_at ?? now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropColumn([
                'jenis',
                'periode',
                'nomor_struk',
                'metode',
                'catatan',
                'diverifikasi_pada',
            ]);
        });
    }
};
