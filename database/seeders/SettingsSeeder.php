<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // الهوية
            ['key' => 'site_name', 'value' => 'تحفيظ بريدة', 'type' => 'text', 'group' => 'identity', 'label' => 'اسم الموقع'],
            ['key' => 'association_name', 'value' => 'الجمعية الخيرية لتحفيظ القرآن الكريم ببريدة', 'type' => 'text', 'group' => 'identity', 'label' => 'الاسم الرسمي للجمعية'],
            ['key' => 'logo', 'value' => 'assets/img/logo.png', 'type' => 'image', 'group' => 'identity', 'label' => 'الشعار'],
            ['key' => 'logo_white', 'value' => 'assets/img/logo-white2.png', 'type' => 'image', 'group' => 'identity', 'label' => 'الشعار (أبيض للتذييل)'],
            ['key' => 'founding_year', 'value' => '1403 هـ', 'type' => 'text', 'group' => 'identity', 'label' => 'سنة التأسيس'],
            ['key' => 'license_number', 'value' => '3104', 'type' => 'text', 'group' => 'identity', 'label' => 'رقم الترخيص الوزاري'],
            ['key' => 'license_image', 'value' => '', 'type' => 'image', 'group' => 'identity', 'label' => 'صورة ترخيص الجمعية (تظهر في التذييل)'],

            // التذييل والحقوق
            ['key' => 'footer_about', 'value' => 'جمعية خيرية تقدم خدمة تعليم كتاب الله عز و جل لجميع فئات المجتمع', 'type' => 'textarea', 'group' => 'general', 'label' => 'نبذة التذييل'],
            ['key' => 'copyright', 'value' => 'جميع الحقوق محفوظة لتحفيظ البريدة © 2025', 'type' => 'text', 'group' => 'general', 'label' => 'حقوق النشر'],

            // التواصل
            ['key' => 'contact_phone', 'value' => '', 'type' => 'text', 'group' => 'contact', 'label' => 'رقم الهاتف'],
            ['key' => 'contact_email', 'value' => '', 'type' => 'text', 'group' => 'contact', 'label' => 'البريد الإلكتروني'],
            ['key' => 'contact_address', 'value' => 'بريدة - منطقة القصيم', 'type' => 'text', 'group' => 'contact', 'label' => 'العنوان'],
            ['key' => 'map_embed', 'value' => '', 'type' => 'textarea', 'group' => 'contact', 'label' => 'كود خريطة جوجل (iframe)'],

            // وسائل التواصل الاجتماعي
            ['key' => 'social_tiktok', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'تيك توك'],
            ['key' => 'social_instagram', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'انستجرام'],
            ['key' => 'social_youtube', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'يوتيوب'],
            ['key' => 'social_twitter', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'إكس (تويتر)'],
            ['key' => 'social_snapchat', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'سناب شات'],

            // عناوين أقسام الصفحة الرئيسية
            ['key' => 'home_stats_title', 'value' => 'أرقام و إحصائيات جمعية تحفيظ بريدة لعام 2025', 'type' => 'text', 'group' => 'home', 'label' => 'عنوان قسم الإحصائيات'],
            ['key' => 'home_news_title', 'value' => 'أخبار الجمعية', 'type' => 'text', 'group' => 'home', 'label' => 'عنوان قسم الأخبار'],
            ['key' => 'home_awards_title', 'value' => 'جوائز التميز', 'type' => 'text', 'group' => 'home', 'label' => 'عنوان قسم الجوائز'],
            ['key' => 'home_partners_title', 'value' => 'شركاء النجاح', 'type' => 'text', 'group' => 'home', 'label' => 'عنوان قسم الشركاء'],
        ];

        foreach ($settings as $row) {
            Setting::updateOrCreate(['key' => $row['key']], $row);
        }

        // كتل المحتوى (صفحة من نحن)
        $blocks = [
            ['key' => 'about_intro', 'title' => 'عن تحفيظ بريدة', 'group' => 'about', 'sort_order' => 1,
             'body' => 'جهة قرآنية رائدة، تأسست عام 1383هـ، تُعنى بربط المجتمع بكتاب الله تعالى تعلّمًا وتدبرًا وامتثالًا، وتسهم في صناعة أثرٍ قرآني مستدام في حياة الأفراد والمجتمع وتعمل عبر برامج تعليمية ومجتمعية مبتكرة، وبيئات تعليمية جاذبة، تقودها كفاءات ممكنة، وشراكات فاعلة، ضمن نهج مؤسسي يحقق التميز والاستدامة.'],
            ['key' => 'vision', 'title' => 'الرؤية', 'group' => 'about', 'sort_order' => 2,
             'body' => 'مجتمع قرآني في بيئات حافزة، وكفاءات ممكنة فاعلة، واستدامة مالية.'],
            ['key' => 'mission', 'title' => 'الرسالة', 'group' => 'about', 'sort_order' => 3,
             'body' => 'ربط المجتمع بكتاب الله تعالى تعلّمًا وتدبرًا وامتثالًا، من خلال برامج مبتكرة وخدمات متكاملة بمشاركة مجتمعية فاعلة.'],
            ['key' => 'values', 'title' => 'القيم', 'group' => 'about', 'sort_order' => 4,
             'body' => 'الاحتساب، الإتقان، الابتكار، العمل بروح الفريق.'],
            ['key' => 'strategy_map', 'title' => 'الخارطة الاستراتيجية لتحفيظ بريدة', 'group' => 'about', 'sort_order' => 5,
             'body' => 'تنطلق الخارطة الاستراتيجية لتحفيظ بريدة من رسالتها في ربط المجتمع بكتاب الله تعالى وصناعة الأثر القرآني، وتتجه نحو تحقيق رؤيتها في بناء مجتمع قرآني مستدام، من خلال أربعة محاور استراتيجية مترابطة.'],
            ['key' => 'axis_beneficiaries', 'title' => 'محور المستفيدين', 'group' => 'strategy', 'sort_order' => 6,
             'body' => 'التركيز على توسيع قاعدة المستفيدين وتنويعها، ورفع جودة المخرجات التعليمية، وغرس تمثل القرآن في حياة المستفيدين، وتمكين المبادرات القرآنية المجتمعية، بما يعزز الأثر والانتشار.'],
            ['key' => 'axis_financial', 'title' => 'المحور المالي', 'group' => 'strategy', 'sort_order' => 7,
             'body' => 'تحقيق الاستقرار المالي وتنويع مصادر الدخل، والتوسع في الاستثمارات، بما يضمن استدامة العمل القرآني واستمرارية الأثر.'],
            ['key' => 'axis_operations', 'title' => 'محور العمليات الداخلية', 'group' => 'strategy', 'sort_order' => 8,
             'body' => 'ابتكار برامج وبيئات تعليمية جاذبة، وتطوير البرامج القرآنية المجتمعية، وبناء شراكات نوعية، وتعزيز التكامل المؤسسي، وتفعيل التميز التشغيلي والتحول الرقمي.'],
            ['key' => 'axis_learning', 'title' => 'محور التعلم والنمو', 'group' => 'strategy', 'sort_order' => 9,
             'body' => 'بناء القدرات المؤسسية وتعزيز الجدارات الاستراتيجية، واستقطاب الكفاءات، وتحسين بيئة العمل، وتطوير اللوائح والسياسات، وبناء منظومة معرفية داعمة للنمو المستدام.'],
        ];

        foreach ($blocks as $row) {
            ContentBlock::updateOrCreate(['key' => $row['key']], $row);
        }
    }
}
