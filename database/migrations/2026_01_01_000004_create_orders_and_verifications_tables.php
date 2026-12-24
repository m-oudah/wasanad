<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 32)->unique();
            $table->foreignId('donor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('organization_batch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('distributor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('order_type', ['individual', 'organization_child'])->default('individual');
            $table->enum('fulfillment_mode', ['specific_recipient', 'blind_pool'])->default('specific_recipient');
            $table->foreignId('beneficiary_pool_id')->nullable()->constrained('beneficiary_pool')->nullOnDelete();
            $table->foreignId('governorate_id')->constrained();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pickup_point_id')->nullable()->constrained()->nullOnDelete();

            // Encrypted recipient PII for specific_recipient orders (null for blind_pool)
            $table->text('recipient_name_encrypted')->nullable();
            $table->text('recipient_phone_encrypted')->nullable();
            $table->text('recipient_address_encrypted')->nullable();

            // Donor & Gift Card info
            $table->string('donor_name')->nullable();
            $table->string('donor_email')->nullable();
            $table->boolean('hide_sender')->default(false);
            $table->text('gift_message')->nullable();

            // Multi-currency & Immutable Price Snapshots
            $table->string('currency', 3)->default('USD');
            $table->decimal('fx_rate_snapshot', 12, 6)->default(1.000000);
            $table->decimal('subtotal_usd', 10, 2)->default(0);
            $table->decimal('packaging_fee_usd', 10, 2)->default(0);
            $table->decimal('delivery_fee_usd', 10, 2)->default(0);
            $table->decimal('total_usd', 10, 2)->default(0);
            $table->decimal('total_charged', 10, 2)->default(0);

            // Payment & Counter Cache Guard
            $table->string('payment_gateway', 32)->nullable();
            $table->string('payment_reference', 128)->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded', 'partially_refunded'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamp('orders_counted_at')->nullable()->index();

            // Delivery Lifecycle
            $table->enum('delivery_status', [
                'pending',
                'assigned',
                'out_for_delivery',
                'delivered_otp',
                'delivered_exception',
                'cancelled',
            ])->default('pending');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['payment_status', 'delivery_status']);
            $table->index(['governorate_id', 'delivery_status']);
            $table->index(['distributor_id', 'delivery_status']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained();
            $table->string('item_name_ar_snapshot');
            $table->string('item_name_en_snapshot');
            $table->decimal('unit_price_usd_snapshot', 10, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('line_total_usd_snapshot', 10, 2);
            $table->json('custom_components_json')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'item_id']);
        });

        Schema::create('order_packaging', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('packaging_type_id')->constrained();
            $table->string('packaging_name_ar_snapshot');
            $table->string('packaging_name_en_snapshot');
            $table->decimal('price_usd_snapshot', 10, 2)->default(0);
            $table->text('gift_card_message')->nullable();
            $table->boolean('hide_sender')->default(false);
            $table->timestamps();
        });

        Schema::create('order_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            // ONLY hashed OTP is ever stored — never expose raw OTP or hash to distributor
            $table->string('otp_hash');
            $table->timestamp('otp_sent_at')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->unsignedTinyInteger('attempts_count')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by_distributor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('verification_method', ['pending', 'blind_otp', 'supervisor_exception'])->default('pending');
            $table->text('exception_reason')->nullable();
            $table->foreignId('exception_approved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sms_provider_message_id', 128)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_verifications');
        Schema::dropIfExists('order_packaging');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
