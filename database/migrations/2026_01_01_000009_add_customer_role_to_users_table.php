<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('customer', 'organization', 'distributor', 'admin') NOT NULL DEFAULT 'customer'");
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'customer')->update(['role' => 'organization']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('organization', 'distributor', 'admin') NOT NULL DEFAULT 'organization'");
    }
};
