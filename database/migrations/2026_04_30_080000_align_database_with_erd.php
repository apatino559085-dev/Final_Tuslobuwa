<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename menu_items to products
        if (Schema::hasTable('menu_items') && !Schema::hasTable('products')) {
            Schema::rename('menu_items', 'products');
        }

        // 2. Adjust products table columns
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'menu_item_id')) {
                $table->renameColumn('menu_item_id', 'product_id');
            }
        });

        // 3. Adjust order_items table columns
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'menu_item_id')) {
                $table->renameColumn('menu_item_id', 'product_id');
            }
        });

        // 4. Create payments table as per ERD
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id('payment_id');
                $table->unsignedBigInteger('order_id');
                $table->decimal('amount', 10, 2);
                $table->string('payment_method');
                $table->dateTime('payment_date');
                $table->timestamps();

                $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
            });
        }

        // 5. Align orders table (ensure table_number is int as per ERD)
        Schema::table('orders', function (Blueprint $table) {
            // We'll keep existing columns but ensure table_number is compatible
            // ERD shows it as int, currently it's string.
            $table->integer('table_number')->change();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        
        Schema::table('order_items', function (Blueprint $table) {
            $table->renameColumn('product_id', 'menu_item_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('product_id', 'menu_item_id');
        });

        if (Schema::hasTable('products')) {
            Schema::rename('products', 'menu_items');
        }
    }
};
