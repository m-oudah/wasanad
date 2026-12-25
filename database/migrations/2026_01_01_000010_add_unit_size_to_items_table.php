<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('unit_size_ar', 80)->nullable()->after('name_en');
            $table->string('unit_size_en', 80)->nullable()->after('unit_size_ar');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['unit_size_ar', 'unit_size_en']);
        });
    }
};
