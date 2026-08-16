<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // أئمة بريدة
        Schema::create('imams', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // اسم الإمام
            $table->string('photo')->nullable();         // صورة (اختياري)
            $table->string('audio')->nullable();         // ملف صوتي (تلاوة)
            $table->string('mosque_name')->nullable();   // اسم المسجد
            $table->string('mosque_location')->nullable(); // رابط موقع المسجد (خرائط جوجل)
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imams');
    }
};
