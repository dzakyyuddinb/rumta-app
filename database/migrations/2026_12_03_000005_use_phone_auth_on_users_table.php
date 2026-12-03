<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->unique()->after('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        // Isi nomor HP untuk akun yang sudah ada agar tetap bisa login.
        $users = DB::table('users')->orderBy('id')->get(['id', 'email', 'role', 'phone']);
        foreach ($users as $u) {
            if (! empty($u->phone)) {
                continue;
            }

            $candidate = null;
            if ($u->email === 'admin@rumta.test') {
                $candidate = '081200000001';
            } elseif ($u->role === 'santri') {
                $noWa = DB::table('santris')->where('user_id', $u->id)->value('no_wa');
                if (! empty($noWa)) {
                    $candidate = self::normalize($noWa);
                }
            }

            if (empty($candidate) || DB::table('users')->where('phone', $candidate)->exists()) {
                $candidate = '0800'.str_pad((string) $u->id, 8, '0', STR_PAD_LEFT);
                $n = 1;
                while (DB::table('users')->where('phone', $candidate)->exists()) {
                    $candidate = '0800'.str_pad((string) ($u->id * 100 + $n), 8, '0', STR_PAD_LEFT);
                    $n++;
                }
            }

            DB::table('users')->where('id', $u->id)->update(['phone' => $candidate]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }

    private static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0'.$digits;
        }

        return $digits;
    }
};
