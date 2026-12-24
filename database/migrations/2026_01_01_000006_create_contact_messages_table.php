<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 32)->unique();
            $table->string('name', 120);
            $table->string('email', 150);
            $table->string('phone', 32)->nullable();
            $table->enum('inquiry_type', ['individual', 'organization', 'order_support', 'partnership', 'other'])
                ->default('individual');
            $table->string('order_number', 32)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->enum('status', ['new', 'in_progress', 'resolved'])->default('new');
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
