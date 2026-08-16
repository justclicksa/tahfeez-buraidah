<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * مركز الصور: مواضيع مصوّرة تُعرض كقائمة (مثل الإنتاج المرئي)،
 * ويُتصفَّح محتوى كل موضوع داخل الموقع — سواء كان مصدره مجلد Google Drive أو صوراً مرفوعة.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_albums', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('source_type')->default('drive');   // drive | upload
            $table->string('drive_folder_url')->nullable();     // رابط مجلد Google Drive المشارك
            $table->date('event_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('album_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('photo_albums')->cascadeOnDelete();
            $table->string('image');
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['album_id', 'sort_order']);
        });

        // إعداد مفتاح Google Drive API — يمكّن عرض صور المجلد داخل الموقع بمعرض أصلي
        if (! DB::table('settings')->where('key', 'google_drive_api_key')->exists()) {
            DB::table('settings')->insert([
                'key' => 'google_drive_api_key',
                'value' => null,
                'type' => 'text',
                'group' => 'integrations',
                'label' => 'مفتاح Google Drive API',
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ربط بطاقة «مركز الصور» في المركز الإعلامي بالصفحة الجديدة بدل الرابط الميت
        DB::table('media_sections')
            ->where('title', 'مركز الصور')
            ->whereIn('link', ['#', ''])
            ->update(['link' => '/photos']);
    }

    public function down(): void
    {
        Schema::dropIfExists('album_photos');
        Schema::dropIfExists('photo_albums');
        DB::table('settings')->where('key', 'google_drive_api_key')->delete();
    }
};
