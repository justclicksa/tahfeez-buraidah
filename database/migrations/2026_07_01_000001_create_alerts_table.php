<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // شريط التنبيهات العلوي
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('content');                 // نص التنبيه
            $table->string('link')->nullable();        // رابط اختياري
            $table->string('bg_color')->default('#007497'); // لون الخلفية
            $table->string('text_color')->default('#ffffff'); // لون النص
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
