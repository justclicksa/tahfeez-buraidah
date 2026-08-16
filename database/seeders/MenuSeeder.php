<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // لا نُكرّر الزرع إذا كانت القائمة معبّأة مسبقاً
        if (MenuItem::exists()) {
            return;
        }

        $order = 0;

        MenuItem::create(['title' => 'الرئيسية', 'type' => 'route', 'value' => 'home', 'sort_order' => $order++]);

        $about = MenuItem::create(['title' => 'عن تحفيظ بريدة', 'type' => 'route', 'value' => null, 'sort_order' => $order++]);
        $childOrder = 0;
        foreach ([
            ['من نحن', 'about'],
            ['التنظيم و المقرات', 'organize'],
            ['الحوكمة و الشفافية', 'transparency'],
            ['الإدارات التعليمية', 'departments'],
            ['أئمة بريدة', 'imams'],
        ] as [$title, $route]) {
            MenuItem::create(['title' => $title, 'type' => 'route', 'value' => $route, 'parent_id' => $about->id, 'sort_order' => $childOrder++]);
        }

        $services = MenuItem::create(['title' => 'بوابة الخدمات', 'type' => 'route', 'value' => 'services', 'sort_order' => $order++]);
        MenuItem::create(['title' => 'التوظيف', 'type' => 'route', 'value' => 'jobs', 'parent_id' => $services->id, 'sort_order' => 0]);
        MenuItem::create(['title' => 'التطوع', 'type' => 'route', 'value' => 'volunteer', 'parent_id' => $services->id, 'sort_order' => 1]);
        MenuItem::create(['title' => 'طلب زيارة', 'type' => 'route', 'value' => 'visit-request', 'parent_id' => $services->id, 'sort_order' => 2]);
        MenuItem::create(['title' => 'الشكاوى والاقتراحات', 'type' => 'route', 'value' => 'complaints', 'parent_id' => $services->id, 'sort_order' => 3]);

        $media = MenuItem::create(['title' => 'المركز الإعلامي', 'type' => 'route', 'value' => 'media.center', 'sort_order' => $order++]);
        MenuItem::create(['title' => 'الأخبار', 'type' => 'route', 'value' => 'news.index', 'parent_id' => $media->id, 'sort_order' => 0]);
        MenuItem::create(['title' => 'الإنتاج المرئي', 'type' => 'route', 'value' => 'videos', 'parent_id' => $media->id, 'sort_order' => 1]);
        MenuItem::create(['title' => 'مركز الصور', 'type' => 'route', 'value' => 'photos', 'parent_id' => $media->id, 'sort_order' => 2]);
        MenuItem::create(['title' => 'الجوائز والإنجازات', 'type' => 'route', 'value' => 'awards', 'parent_id' => $media->id, 'sort_order' => 3]);
        MenuItem::create(['title' => 'الأرقام والإحصائيات', 'type' => 'route', 'value' => 'stats', 'parent_id' => $media->id, 'sort_order' => 4]);

        $donate = MenuItem::create(['title' => 'تبرع معنا', 'type' => 'route', 'value' => null, 'sort_order' => $order++]);
        MenuItem::create(['title' => 'المتاجر الإلكترونية', 'type' => 'route', 'value' => 'donate.shops', 'parent_id' => $donate->id, 'sort_order' => 0]);
        MenuItem::create(['title' => 'أرقام الحسابات', 'type' => 'route', 'value' => 'donate.accounts', 'parent_id' => $donate->id, 'sort_order' => 1]);
    }
}
