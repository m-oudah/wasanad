<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'individual')
            ->update(['role' => 'organization']);

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organization', 'distributor', 'admin') NOT NULL DEFAULT 'organization'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('individual', 'organization', 'distributor', 'admin') NOT NULL DEFAULT 'individual'");
    }
};
