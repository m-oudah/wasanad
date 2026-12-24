<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiary_pool', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->foreignId('governorate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->text('full_name_encrypted');
            $table->text('phone_encrypted');
            $table->string('phone_hash', 64)->index();
            $table->text('national_id_encrypted')->nullable();
            $table->text('address_encrypted')->nullable();
            $table->unsignedTinyInteger('family_size')->default(4);
            $table->unsignedSmallInteger('priority_score')->default(50);
            $table->timestamp('last_served_at')->nullable()->index();
            $table->unsignedSmallInteger('cooldown_days')->default(14);
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['governorate_id', 'is_verified', 'is_active']);
        });

        Schema::create('organization_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('users')->cascadeOnDelete();
            $table->string('batch_code', 32)->unique();
            $table->string('title');
            $table->foreignId('governorate_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('delivered_count')->default(0);
            $table->unsignedInteger('exception_count')->default(0);
            $table->string('currency', 3)->default('USD');
            $table->decimal('fx_rate_snapshot', 12, 6)->default(1.000000);
            $table->decimal('total_amount_usd', 12, 2)->default(0);
            $table->decimal('total_amount_charged', 12, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'refunded', 'failed'])->default('pending');
            $table->enum('status', [
                'draft',
                'queued',
                'processing',
                'ready_for_distribution',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['organization_id', 'status']);
        });

        Schema::create('excel_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('organization_batch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('original_filename');
            $table->string('stored_path');
            $table->enum('status', ['pending', 'validating', 'processing', 'completed', 'failed'])->default('pending');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('valid_rows')->default(0);
            $table->unsignedInteger('invalid_rows')->default(0);
            $table->json('errors_json')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excel_imports');
        Schema::dropIfExists('organization_batches');
        Schema::dropIfExists('beneficiary_pool');
    }
};
