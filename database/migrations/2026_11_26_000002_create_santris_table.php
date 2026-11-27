<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // TODO: kolom data diri menyusul (tempat/tanggal lahir, wali, alamat, dll.)
            $table->string('nama_lengkap');

            // pending -> trial -> lanjut | tidak_lanjut
            $table->enum('status', ['pending', 'trial', 'lanjut', 'tidak_lanjut'])->default('pending');
            $table->date('trial_mulai')->nullable();
            $table->date('trial_selesai')->nullable();
            $table->text('catatan_guru')->nullable();
            $table->foreignId('direview_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
