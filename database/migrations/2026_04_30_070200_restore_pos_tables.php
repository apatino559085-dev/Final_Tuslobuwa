<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id('order_id');
                $table->dateTime('order_date');
                $table->string('table_number')->nullable();
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->string('payment_method')->default('cash'); // cash, gcash, maya, pending
                $table->string('status')->default('pending'); // pending, preparing, ready, served, paid, cancelled
                $table->unsignedBigInteger('user_id')->nullable(); // Cashier who processed the payment
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id('order_item_id');
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('menu_item_id');
                $table->integer('quantity');
                $table->decimal('price', 10, 2)->default(0);
                $table->decimal('subtotal', 10, 2);
                $table->timestamps();

                $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
                $table->foreign('menu_item_id')->references('menu_item_id')->on('menu_items')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
