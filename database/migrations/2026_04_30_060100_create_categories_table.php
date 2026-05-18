<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('categories')) return;
        Schema::create('categories', function (Blueprint $table) {
            $table->id('category_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Seed default categories for Tuslob Buwa
        DB::table('categories')->insert([
            ['name' => 'Main Course', 'description' => 'Hearty meals and specialty dishes.'],
            ['name' => 'Extras', 'description' => 'Additional items like rice and toppings.'],
            ['name' => 'Beverages', 'description' => 'Refreshing drinks and juices.'],
            ['name' => 'Desserts', 'description' => 'Sweet treats to end your meal.'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
