<?php

namespace Database\Seeders;

use App\Models\MediaSection;
use App\Models\News;
use App\Models\Video;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        // الأخبار
        $news = [
            [
                'title' => 'إطلاق جائزة الناشئة للقرآن الكريم',
                'excerpt' => 'تعلن الجمعية عن إطلاق جائزة الناشئة للقرآن الكريم في دورتها الأولى لعام 1447 هـ، بجوائز إجمالية تبلغ مليون ريال، موجهة للفئة العمرية حتى 12 سنة، عبر 6 فروع متنوعة.',
                'image' => 'assets/img/news/news-1.jpeg',
            ],
            [
                'title' => 'تحويل الدراسة إلى عن بُعد',
                'excerpt' => 'نظراً للظروف الجوية، يتم تعليق الدراسة الحضورية اعتباراً من 24-6-1447 هـ، والمتابعة من خلال الدراسة عن بُعد.',
                'image' => 'assets/img/news/news-2.jpeg',
            ],
            [
                'title' => 'دعوة لحضور الحفل الختامي',
                'excerpt' => 'تتشرف الجمعية بدعوتكم لحضور الحفل الختامي لجائزة معالي الشيخ عبدالمحسن بن عبدالعزيز التويجري، وذلك مغرب الأربعاء 26/6/1447 هـ.',
                'image' => 'assets/img/news/news-3.jpeg',
            ],
            [
                'title' => 'شراكة نوعية مع شركة المنارة الوقفية',
                'excerpt' => 'توقيع اتفاقية تعاون مع شركة المنارة الوقفية بهدف تعزيز تعليم كتاب الله وخدمة المستفيدين.',
                'image' => 'assets/img/news/news-4.jpeg',
            ],
        ];
        foreach ($news as $i => $n) {
            News::updateOrCreate(
                ['title' => $n['title']],
                [
                    'slug' => News::uniqueSlug($n['title']),
                    'excerpt' => $n['excerpt'],
                    'body' => $n['excerpt'],
                    'image' => $n['image'],
                    'published_at' => '2025-12-10',
                    'is_published' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }

        // الفيديوهات
        $videos = [
            ['حفل تخريج حفاظ القرآن #حافظ_23', 'تغطية رسمية', 'https://www.youtube.com/embed/IgU1pC-cRYQ'],
            ['تلاوة عذبة للحافظ سليمان المهنا', 'نماذج المخرجات', 'https://www.youtube.com/embed/VppSre6urOU'],
            ['فيلم حملة #تظلل_بالقرآن', 'عن الجمعية', 'https://www.youtube.com/embed/Mhvr72z831g'],
        ];
        foreach ($videos as $i => $v) {
            Video::updateOrCreate(
                ['youtube_url' => $v[2]],
                ['title' => $v[0], 'category' => $v[1], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // أقسام المركز الإعلامي
        $sections = [
            ['الأخبار', 'fa-solid fa-newspaper', '/news'],
            ['أرقام تحفيظ بريدة', 'fa-solid fa-chart-simple', '/stats'],
            ['الإنجازات والجوائز', 'fa-solid fa-trophy', '/awards'],
            ['مركز الصور', 'fa-solid fa-images', '#'],
            ['أبرز البرامج والمشاريع', 'fa-solid fa-diagram-project', '/about#programs'],
            ['الإنتاج المرئي', 'fa-solid fa-video', '/videos'],
            ['دليل الهوية', 'fa-solid fa-palette', '#'],
        ];
        foreach ($sections as $i => $s) {
            MediaSection::updateOrCreate(
                ['title' => $s[0]],
                ['icon' => $s[1], 'link' => $s[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
