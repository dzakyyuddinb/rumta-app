<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun guru/admin awal. GANTI password setelah login pertama.
        User::updateOrCreate(
            ['phone' => '081200000001'],
            ['name' => 'Admin Guru', 'password' => 'password123', 'role' => 'admin']
        );
    }
}
