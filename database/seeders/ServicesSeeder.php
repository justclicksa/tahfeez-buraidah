<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Store;
use App\Models\Vacancy;
use App\Models\VolunteerOpportunity;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        // الوظائف الشاغرة
        $vacancies = [
            'موظف اتصال مؤسسي',
            'موظف تنمية موارد مالية',
            'أخصائي تسويق',
            'موظف تدريب وتأهيل',
        ];
        foreach ($vacancies as $i => $title) {
            Vacancy::updateOrCreate(
                ['title' => $title],
                ['description' => 'انضم إلى فريق عمل جمعية تحفيظ بريدة في وظيفة ' . $title . '.', 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // فرص التطوع
        $volunteerText = 'تعلن جمعية بريدة لتحفيظ القرآن الكريم عن فتح باب التطوع في مختلف مجالات العمل بالجمعية. نحن نؤمن بأن كل جهد، مهما كان صغيراً، يساهم في بناء جيل حامل لكتاب الله.';
        foreach (['فرصة تطوعية (أ)', 'فرصة تطوعية (ب)'] as $i => $title) {
            VolunteerOpportunity::updateOrCreate(
                ['title' => $title],
                ['description' => $volunteerText, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // الحسابات البنكية
        $accounts = [
            ['الحساب العام', '21200608010045106', 'SA2380000212608010045106'],
            ['حساب الأوقاف', '21200608010000770', 'SA1880000212608010000770'],
            ['حساب الزكاة', '19200608010288882', 'SA4080000192608010288882'],
            ['إدارة تعليم البنين', '21200608010214223', 'SA4280000212608010214223'],
            ['إدارة الدور النسائية', '21200608010261117', 'SA4580000212608010261117'],
            ['معهد الفتيات', '19200608010076667', 'SA55800001926080100766667'],
            ['معهد الإمام عاصم', '40700608010310034', 'SA4680000407608010310034'],
        ];
        foreach ($accounts as $i => $a) {
            BankAccount::updateOrCreate(
                ['name' => $a[0]],
                ['account_number' => $a[1], 'iban' => $a[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // المتاجر الإلكترونية
        $stores = [
            ['متجر إدارة البنين', 'https://give.qb.org.sa/', 'assets/img/branches-logos/boys.png'],
            ['متجر معهد الفتيات', 'https://qgi.org.sa/', 'assets/img/branches-logos/girls.png'],
            ['متجر الدور النسائية', 'https://store.gqb.org.sa/', 'assets/img/branches-logos/ladies.png'],
        ];
        foreach ($stores as $i => $s) {
            Store::updateOrCreate(
                ['name' => $s[0]],
                ['url' => $s[1], 'logo' => $s[2], 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
