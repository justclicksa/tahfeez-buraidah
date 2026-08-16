<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * إعدادات نظام «المسح الأمني» (مفتاح/قيمة JSON) — خاصة بالاستبيان،
 * منفصلة عن جدول settings العام للموقع لتفادي التعارض.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_settings');
    }
};
