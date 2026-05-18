<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations — rebuild database for Menu System.
     */
    public function up(): void
    {
        // Drop all old POS tables that are no longer needed
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('menu_item_ingredients');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('stock_ins');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('menu_items');
        Schema::enableForeignKeyConstraints();

        // Create menu_items table
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id('menu_item_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // pork, chicken, fish, beef, seafood, vegetable, dessert, beverage, rice, other
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable(); // path to dish image
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
