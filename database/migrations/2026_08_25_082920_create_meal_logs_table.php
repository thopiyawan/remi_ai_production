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
        Schema::create('meal_logs', function (Blueprint $table) {
            $table->id();

            // เชื่อมกับมื้ออาหาร
            $table->foreignId('meal_transaction_id')
                ->constrained('meal_transactions')
                ->restrictOnDelete();

            // เชื่อมกับเมนูอาหาร (ถ้าเป็นการแก้ไขระดับมื้ออาจไม่มี)
            $table->foreignId('meal_item_id')
                ->nullable()
                ->constrained('meal_items')
                ->restrictOnDelete();

            // ประเภทการเปลี่ยนแปลง
            // created, updated, deleted, restored, reviewed
            $table->string('action', 30);

            // ชื่อฟิลด์ที่เปลี่ยนแปลง
            $table->string('field_name', 100)->nullable();

            // ค่าเดิมและค่าใหม่
            $table->longText('old_value')->nullable();
            $table->longText('new_value')->nullable();

            // เหตุผลในการแก้ไข
            $table->string('change_reason', 100)->nullable();
            $table->text('note')->nullable();

            // ผู้ดำเนินการ
            // ai, patient, nutritionist, doctor, admin, system
            $table->string('actor_type', 30);
            $table->string('actor_id', 100)->nullable();

            $table->timestamps();

            // Index สำหรับค้นหาประวัติ
            $table->index(['meal_transaction_id', 'created_at']);
            $table->index(['meal_item_id', 'created_at']);
            $table->index('actor_id');
            $table->index('field_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_logs');
    }
};
