<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // عناصر القائمة العلوية الديناميكية
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->default('route');   // route | url | page
            $table->string('value')->nullable();        // اسم المسار | الرابط | slug الصفحة
            $table->unsignedBigInteger('parent_id')->nullable(); // للقوائم المنسدلة
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('parent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
