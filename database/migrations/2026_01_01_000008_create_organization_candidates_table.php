<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('governorate_id')->constrained();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->text('full_name_encrypted');
            $table->text('phone_encrypted');
            $table->string('phone_hash', 64)->index();
            $table->text('address_encrypted')->nullable();
            $table->unsignedTinyInteger('family_size')->default(5);
            $table->foreignId('proposed_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->text('vulnerability_note')->nullable();
            $table->enum('status', ['nominated', 'approved', 'rejected', 'converted_to_order'])->default('nominated');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['organization_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_candidates');
    }
};
