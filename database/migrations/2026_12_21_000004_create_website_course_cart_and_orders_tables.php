<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_course_carts', function (Blueprint $table) {
            $table->id();
            $table->string('cart_token', 100)->index();
            $table->unsignedBigInteger('website_course_id')->index();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(['cart_token', 'website_course_id']);
        });

        Schema::create('website_course_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->string('cart_token', 100)->nullable()->index();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 30);
            $table->string('customer_city')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('payment_status', 30)->default('pending');
            $table->string('razorpay_order_id')->nullable()->index();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('website_course_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('website_course_order_id')->index();
            $table->unsignedBigInteger('website_course_id');
            $table->string('course_name');
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_course_order_items');
        Schema::dropIfExists('website_course_orders');
        Schema::dropIfExists('website_course_carts');
    }
};
