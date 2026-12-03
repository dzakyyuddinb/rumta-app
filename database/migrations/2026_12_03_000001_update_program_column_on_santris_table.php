<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum menjadi string agar mendukung program 'diniyyah' secara portabel (MySQL & SQLite).
        Schema::table('santris', function (Blueprint $table) {
            $table->string('program', 30)->nullable()->change();
        });

        DB::table('santris')
            ->where('program', 'tahfidz')
            ->update(['program' => 'diniyyah']);
    }

    public function down(): void
    {
        DB::table('santris')
            ->where('program', 'diniyyah')
            ->update(['program' => 'tahfidz']);
    }
};
