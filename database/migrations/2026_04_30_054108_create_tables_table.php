<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('tables')) return;
        Schema::create('tables', function (Blueprint $table) {
            $table->id('table_id');
            $table->string('name'); // e.g. "Table 1", "VIP 1"
            $table->string('status')->default('available'); // available, occupied, reserved
            $table->integer('capacity')->default(4);
            $table->integer('x_pos')->default(0); // For visual floor plan
            $table->integer('y_pos')->default(0); // For visual floor plan
            $table->timestamps();
        });

        // Seed some default tables
        DB::table('tables')->insert([
            ['name' => 'Table 1', 'x_pos' => 100, 'y_pos' => 100, 'status' => 'available'],
            ['name' => 'Table 2', 'x_pos' => 250, 'y_pos' => 100, 'status' => 'available'],
            ['name' => 'Table 3', 'x_pos' => 400, 'y_pos' => 100, 'status' => 'occupied'],
            ['name' => 'Table 4', 'x_pos' => 100, 'y_pos' => 250, 'status' => 'available'],
            ['name' => 'Table 5', 'x_pos' => 250, 'y_pos' => 250, 'status' => 'reserved'],
            ['name' => 'Table 6', 'x_pos' => 400, 'y_pos' => 250, 'status' => 'available'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
