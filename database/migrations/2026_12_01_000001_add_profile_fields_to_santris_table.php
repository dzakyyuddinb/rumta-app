<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('nama_panggilan', 100)->nullable()->after('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('nama_panggilan');
            $table->string('tempat_lahir', 100)->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('pendidikan', 100)->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('pendidikan');

            $table->string('nama_wali')->nullable()->after('alamat');
            $table->string('no_wa', 25)->nullable()->after('nama_wali');
            $table->string('pekerjaan_wali', 100)->nullable()->after('no_wa');

            $table->enum('program', ['iqro', 'alquran', 'tahfidz'])->nullable()->after('pekerjaan_wali');
            $table->string('kemampuan_awal')->nullable()->after('program');
        });
    }

    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn([
                'nama_panggilan',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'pendidikan',
                'alamat',
                'nama_wali',
                'no_wa',
                'pekerjaan_wali',
                'program',
                'kemampuan_awal',
            ]);
        });
    }
};
