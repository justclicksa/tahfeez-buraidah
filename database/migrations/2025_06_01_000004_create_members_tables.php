<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // المؤسسون
        Schema::create('founders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_deceased')->default(false); // رحمه الله
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // مجلس الإدارة
        Schema::create('board_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // أعضاء الجمعية العمومية
        Schema::create('assembly_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // فريق العمل (الإدارة التنفيذية)
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('assembly_members');
        Schema::dropIfExists('board_members');
        Schema::dropIfExists('founders');
    }
};
