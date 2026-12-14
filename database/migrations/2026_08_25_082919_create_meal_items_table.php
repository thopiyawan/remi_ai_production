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
        // Schema::create('meal_items', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        Schema::create('meal_items', function (Blueprint $table) {
            $table->id();

            // เชื่อมกับมื้ออาหาร
            $table->foreignId('meal_transaction_id')
                ->constrained('meal_transactions')
                ->restrictOnDelete();

            // ข้อมูลเมนูอาหาร
            $table->string('food_name');
            $table->decimal('portion', 10, 2)->nullable();
            $table->string('unit', 50)->nullable();

            // น้ำหนักอาหารเป็นกรัม
            $table->decimal('weight_g', 10, 2)->nullable();

            // ส่วนประกอบของเมนู (JSON)
            $table->json('ingredients')->nullable();

            // สารอาหารรายเมนู
            $table->decimal('calorie', 10, 2)->default(0);
            $table->decimal('carbohydrate', 10, 2)->default(0);
            $table->decimal('protein', 10, 2)->default(0);
            $table->decimal('fat', 10, 2)->default(0);
            $table->decimal('fiber', 10, 2)->default(0);
            $table->decimal('sugar', 10, 2)->default(0);
            $table->decimal('sodium', 10, 2)->default(0);

            // ความมั่นใจของ AI รายเมนู (ถ้ามี)
            $table->decimal('confidence_score', 5, 2)->nullable();

            // แหล่งที่มาของข้อมูล
            $table->string('created_source', 30)->default('ai');
            $table->string('last_updated_source', 30)->nullable();

            // ผู้สร้างและผู้แก้ไขล่าสุด
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('meal_transaction_id');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_items');
    }
};
