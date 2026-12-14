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
     
        Schema::create('meal_transactions', function (Blueprint $table) {
            $table->id();

            // ข้อมูลเจ้าของมื้ออาหาร
            $table->string('user_id', 255);

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users_register')
                ->restrictOnDelete();

            // ข้อมูลมื้ออาหาร
            $table->string('meal_type', 30);
            $table->date('meal_date');
            $table->time('meal_time')->nullable();
            $table->text('image_url')->nullable();

            // สถานะ AI และการตรวจสอบ
            $table->string('ai_status', 30)->default('pending');
            $table->string('review_status', 30)->default('pending');

            // ข้อมูลอาหารจาก AI
            $table->text('full_foodname')->nullable();
            $table->string('meal_risk_level', 30)->nullable();
            $table->decimal('portion_estimation', 10, 2)->nullable();

            // สารอาหารรวมทั้งมื้อ
            $table->decimal('total_calorie', 10, 2)->default(0);
            $table->decimal('total_carbohydrate', 10, 2)->default(0);
            $table->decimal('total_protein', 10, 2)->default(0);
            $table->decimal('total_fat', 10, 2)->default(0);
            $table->decimal('total_fiber', 10, 2)->default(0);
            $table->decimal('total_sugar', 10, 2)->default(0);
            $table->decimal('total_sodium', 10, 2)->default(0);

            // ผลการประเมิน
            $table->string('gl_level', 20)->nullable();
            $table->string('gdm_risk', 30)->nullable();
            $table->text('analysis_message')->nullable();
            $table->text('recommendation')->nullable();

            // ความมั่นใจของ AI (0-100)
            $table->decimal('confidence', 5, 2)->nullable();

            // คำแนะนำจาก AI หลายรายการ
            $table->json('recommendations')->nullable();

            // เก็บ Raw JSON ที่ได้รับจาก Gemini
            $table->longText('ai_raw_response')->nullable();
            $table->string('ai_model', 100)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index(['user_id', 'meal_date']);
            $table->index('ai_status');
            $table->index('review_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_transactions');
    }
};
