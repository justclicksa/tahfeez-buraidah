<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * «متاح بالرابط المباشر» (غير مُدرج) — على غرار الفيديوهات غير المدرجة في يوتيوب.
 *
 * منشور = يظهر في القوائم ويُفتح بالرابط.
 * غير منشور + متاح بالرابط = لا يظهر في أي قائمة، لكن من يملك الرابط يفتحه.
 * غير منشور + غير متاح = مخفي تماماً (404).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->boolean('is_unlisted')->default(false)->after('is_published');
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->boolean('is_unlisted')->default(false)->after('is_active');
        });

        Schema::table('photo_albums', function (Blueprint $table) {
            $table->boolean('is_unlisted')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('news', fn (Blueprint $t) => $t->dropColumn('is_unlisted'));
        Schema::table('videos', fn (Blueprint $t) => $t->dropColumn('is_unlisted'));
        Schema::table('photo_albums', fn (Blueprint $t) => $t->dropColumn('is_unlisted'));
    }
};
