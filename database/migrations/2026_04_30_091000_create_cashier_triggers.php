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
        // 1. Create order_status_logs table for Trigger #2 (Audit Trail)
        if (!Schema::hasTable('order_status_logs')) {
            Schema::create('order_status_logs', function (Blueprint $table) {
                $table->id('log_id');
                $table->unsignedBigInteger('order_id');
                $table->string('old_status');
                $table->string('new_status');
                $table->timestamp('changed_at')->useCurrent();
            });
        }

        // 2. TRIGGER #1: Update_Order_Total_After_Insert
        // Automatically updates the order's total_amount when an item is added
        DB::unprepared("DROP TRIGGER IF EXISTS Update_Order_Total_After_Insert");
        DB::unprepared("
            CREATE TRIGGER Update_Order_Total_After_Insert
            AFTER INSERT ON order_items
            FOR EACH ROW
            BEGIN
                UPDATE orders 
                SET total_amount = total_amount + NEW.subtotal
                WHERE order_id = NEW.order_id;
            END
        ");

        // 3. TRIGGER #2: Log_Order_Status_Change
        // Automatically logs status changes (e.g. pending -> paid) for audit trail
        DB::unprepared("DROP TRIGGER IF EXISTS Log_Order_Status_Change");
        DB::unprepared("
            CREATE TRIGGER Log_Order_Status_Change
            AFTER UPDATE ON orders
            FOR EACH ROW
            BEGIN
                IF OLD.status <> NEW.status THEN
                    INSERT INTO order_status_logs (order_id, old_status, new_status, changed_at)
                    VALUES (NEW.order_id, OLD.status, NEW.status, NOW());
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS Update_Order_Total_After_Insert");
        DB::unprepared("DROP TRIGGER IF EXISTS Log_Order_Status_Change");
        Schema::dropIfExists('order_status_logs');
    }
};
