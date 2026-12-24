<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governorates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->decimal('base_delivery_fee_usd', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governorate_id')->constrained()->cascadeOnDelete();
            $table->string('name_ar');
            $table->string('name_en');
            $table->decimal('delivery_fee_override_usd', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['governorate_id', 'is_active']);
        });

        Schema::create('pickup_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('address_ar')->nullable();
            $table->string('address_en')->nullable();
            $table->decimal('delivery_fee_override_usd', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['city_id', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['individual', 'organization', 'distributor', 'admin'])
                ->default('individual')
                ->after('email');
            $table->string('phone', 32)->nullable()->after('role');
            $table->string('organization_name')->nullable()->after('phone');
            $table->foreignId('governorate_id')->nullable()->after('organization_name')
                ->constrained('governorates')->nullOnDelete();
            $table->string('locale', 5)->default('ar')->after('governorate_id');
            $table->boolean('is_active')->default(true)->after('locale');

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['governorate_id']);
            $table->dropColumn(['role', 'phone', 'organization_name', 'governorate_id', 'locale', 'is_active']);
        });
        Schema::dropIfExists('pickup_points');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('governorates');
    }
};
