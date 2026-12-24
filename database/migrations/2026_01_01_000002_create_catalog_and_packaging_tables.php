<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon', 64)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->enum('type', ['basket', 'single_item', 'custom_basket'])->default('basket');
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('short_desc_ar', 280)->nullable();
            $table->string('short_desc_en', 280)->nullable();
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('price_usd', 10, 2);
            $table->string('image_path')->nullable();
            $table->string('image_alt_ar')->nullable();
            $table->string('image_alt_en')->nullable();
            $table->unsignedInteger('orders_count')->default(0);
            $table->boolean('show_orders_count')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'type']);
            $table->index('orders_count');
        });

        Schema::create('basket_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basket_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('component_item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->string('label_ar');
            $table->string('label_en');
            $table->string('quantity_label_ar', 64)->nullable();
            $table->string('quantity_label_en', 64)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('item_governorate_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('governorate_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(10);
            $table->enum('availability_status', ['available', 'limited', 'out_of_stock'])->default('available');
            $table->decimal('price_override_usd', 10, 2)->nullable();
            $table->timestamps();

            $table->unique(['item_id', 'governorate_id']);
            $table->index(['governorate_id', 'availability_status']);
        });

        Schema::create('packaging_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('price_usd', 10, 2)->default(0);
            $table->string('image_path')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packaging_types');
        Schema::dropIfExists('item_governorate_stocks');
        Schema::dropIfExists('basket_items');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};
