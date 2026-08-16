<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // قوالب شعارات البرامج (شعار عائم يمين الصفحة الرئيسية - يُفعّل واحد فقط)
        Schema::create('program_badges', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();       // اسم داخلي للتمييز
            $table->string('image');                    // صورة القالب
            $table->string('link')->nullable();         // رابط عند النقر
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(false); // الافتراضي: غير مفعّل
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_badges');
    }
};
