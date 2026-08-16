<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // الشكاوى والاقتراحات
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('contact_number');
            $table->string('user_type')->nullable(); // student|teacher|parent|staff|other
            $table->text('message');
            $table->string('status')->default('new'); // new | in_progress | closed
            $table->timestamps();
        });

        // طلبات الزيارة
        Schema::create('visit_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_number');
            $table->string('email')->nullable();
            $table->string('organization')->nullable();
            $table->text('purpose');
            $table->string('status')->default('new');
            $table->timestamps();
        });

        // طلبات التطوع
        Schema::create('volunteer_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('national_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('gender')->nullable(); // male | female
            $table->foreignId('opportunity_id')->nullable()->constrained('volunteer_opportunities')->nullOnDelete();
            $table->string('status')->default('new');
            $table->timestamps();
        });

        // طلبات التوظيف
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('vacancy_id')->nullable()->constrained('vacancies')->nullOnDelete();
            $table->string('cv_file')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('volunteer_applications');
        Schema::dropIfExists('visit_requests');
        Schema::dropIfExists('complaints');
    }
};
