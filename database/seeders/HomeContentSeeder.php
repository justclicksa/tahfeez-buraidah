<?php

namespace Database\Seeders;

use App\Models\Award;
use App\Models\Competition;
use App\Models\Partner;
use App\Models\Slider;
use App\Models\Statistic;
use Illuminate\Database\Seeder;

class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        // السلايدر
        Slider::updateOrCreate(['title' => 'تحفيظ بريدة'], [
            'subtitle' => 'الجمعية الخيرية لتحفيظ القرآن الكريم في بريدة هي مؤسسة تعليمية وخيرية عريقة، تابعة لوزارة الموارد البشرية والتنمية الاجتماعية في المملكة العربية السعودية، وتختص بالعناية بكتاب الله تعالى.',
            'image' => 'assets/img/slider/1.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // الإحصائيات (الرئيسية)
        $stats = [
            ['47,337', 'إجمالي الطلاب والطالبات', 'assets/img/stat-icon/Asset 1.png'],
            ['58', 'المجمعات القرآنية للبنين', 'assets/img/stat-icon/Layer_1.png'],
            ['71', 'عدد الدور النسائية', 'assets/img/stat-icon/Asset 5.png'],
            ['890', 'ثلاث معاهد للفتيات', 'assets/img/stat-icon/Asset 2.png'],
            ['267', 'عدد الحُفّاظ', 'assets/img/stat-icon/Asset 3.png'],
            ['1,361', 'المعلمين والمعلمات', 'assets/img/stat-icon/Asset 1.png'],
            ['82', 'المجازين والمجازات', 'assets/img/stat-icon/Asset 1.png'],
            ['5 مليون وجه', 'عدد أوجه المراجعة', 'assets/img/stat-icon/Asset 3.png'],
            ['189,414', 'عدد أوجه التلاوة', 'assets/img/stat-icon/Asset 3.png'],
            ['671,143', 'عدد أوجه الحفظ', 'assets/img/stat-icon/Asset 3.png'],
        ];
        foreach ($stats as $i => $s) {
            Statistic::updateOrCreate(
                ['label' => $s[1], 'category' => 'home'],
                ['value' => $s[0], 'icon' => $s[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // الشركاء
        $partners = ['1.png', '2.png', '3.jpeg', '4.png', '5.png', '6.png'];
        foreach ($partners as $i => $logo) {
            Partner::updateOrCreate(
                ['logo' => "assets/img/partners/{$logo}"],
                ['name' => 'شريك ' . ($i + 1), 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // جوائز التميز (صور)
        foreach (['t1.jpg', 't2.jpg', 't3.jpg'] as $i => $img) {
            Award::updateOrCreate(
                ['image' => "assets/img/prizes/{$img}"],
                ['sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // المسابقات المحلية
        $local = [
            ['مسابقة وزارة الرياضة', 'الأول', 'الأول'],
            ['مسابقة وزارة الرياضة', 'الثالث', 'الأول'],
            ['جائزة خادم الحرمين الشريفين - الدورة 25', 'الأول', 'الأول'],
            ['جائزة خادم الحرمين الشريفين', 'الثالث', 'الثاني'],
            ['جائزة خادم الحرمين الشريفين', 'الرابع', 'الثالث'],
            ['جائزة خادم الحرمين الشريفين', 'الخامس', 'الثاني'],
            ['مسابقة وزارة الداخلية', '15 جزء', 'الأول'],
            ['مسابقة الملك سلمان', 'الأول', 'الأول'],
            ['مسابقة شقائق الرجال', 'الأول', 'الثالث'],
        ];
        foreach ($local as $i => $c) {
            Competition::updateOrCreate(
                ['name' => $c[0], 'branch' => $c[1], 'type' => 'local'],
                ['rank' => $c[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // المسابقات الدولية
        $international = [
            ['جائزة محمد السادس الدولية', 'الثاني', 'الثاني'],
            ['جائزة الكويت الدولية', 'الأول', 'الرابع'],
        ];
        foreach ($international as $i => $c) {
            Competition::updateOrCreate(
                ['name' => $c[0], 'branch' => $c[1], 'type' => 'international'],
                ['rank' => $c[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
