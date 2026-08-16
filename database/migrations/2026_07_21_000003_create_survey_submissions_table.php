<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * نماذج «المسح الأمني» — منقولة من نظام tahfeedh-survey ودُمجت في الموقع.
 * اسم الجدول survey_submissions لتفادي أي تعارض مع جداول الموقع.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_submissions', function (Blueprint $table) {
            $table->id();

            // البيانات الشخصية
            $table->string('first_name');
            $table->string('father_name');
            $table->string('grand_name');
            $table->string('family_name');
            $table->string('id_number', 20)->index();
            $table->string('id_type')->default('هوية وطنية');
            $table->string('id_expiry')->nullable();     // هجري YYYY/MM/DD
            $table->string('nationality')->nullable();
            $table->string('gender')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('birth_date')->nullable();     // هجري YYYY/MM/DD

            // المؤهلات
            $table->string('qualification')->nullable();
            $table->string('major')->nullable();

            // العمل
            $table->string('workplace')->nullable();
            $table->string('job_title')->nullable();

            // التواصل
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();

            // العنوان
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('street')->nullable();
            $table->string('building_no')->nullable();
            $table->string('apt_no')->nullable();

            // الوسائط (مسارات ملفات على قرص public)
            $table->string('photo_path')->nullable();       // الصورة الشخصية
            $table->string('id_photo_path')->nullable();     // صورة الهوية (للإدارة)
            $table->string('signature_path')->nullable();    // التوقيع

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_submissions');
    }
};
