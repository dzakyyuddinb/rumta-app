<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rumta.test'],
            [
                'name' => 'Admin Guru',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );
    }

    public function down(): void
    {
        // Biarkan data user tetap ada saat rollback.
    }
};
