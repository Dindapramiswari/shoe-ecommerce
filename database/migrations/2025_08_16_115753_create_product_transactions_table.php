<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_transactions', function (Blueprint $table) {
            $table->id();

            // ---------------- Customer Info ----------------
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->text('address');
            $table->string('city');
            $table->string('post_code');

            // ---------------- Product Info ----------------
            $table->foreignId('shoe_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('shoe_size');
            $table->unsignedBigInteger('quantity');

            // ---------------- Payment Info ----------------
            $table->string('booking_trx_id');
            $table->unsignedBigInteger('sub_total_amount');
            $table->unsignedBigInteger('grand_total_amount');
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->boolean('is_paid')->default(false);
            $table->foreignId('promo_code_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('proof')->nullable(); // bukti transfer

            // ---------------- Shipping Info ----------------
            $table->string('shipping_method')->nullable();
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->string('tracking_number')->nullable();
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_transactions');
    }
};
