<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * نظام التوظيف الكامل:
 *  1) توسيع جدول الوظائف الشاغرة ببيانات مهنية حقيقية (نوع الدوام، الموقع، تاريخ الإغلاق...).
 *  2) جدول حقول نموذج التقديم الديناميكي — يتحكم فيه موظف الموارد البشرية بالكامل.
 *  3) توسيع جدول طلبات التوظيف لاستيعاب إجابات الحقول الديناميكية والمتابعة الإدارية.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ============ 1) الوظائف الشاغرة ============
        Schema::table('vacancies', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('department')
                ->constrained('departments')->nullOnDelete();
            $table->string('employment_type')->nullable()->after('department_id'); // full_time | part_time | contract | temporary | internship | remote
            $table->string('location')->nullable()->after('employment_type');
            $table->unsignedSmallInteger('positions_count')->default(1)->after('location');
            $table->string('gender_requirement')->default('any')->after('positions_count'); // any | male | female
            $table->string('education_level')->nullable()->after('gender_requirement');
            $table->string('experience')->nullable()->after('education_level');
            $table->string('salary_range')->nullable()->after('experience');
            $table->text('responsibilities')->nullable()->after('requirements');
            $table->date('opens_at')->nullable()->after('responsibilities');
            $table->date('closes_at')->nullable()->after('opens_at');
            $table->boolean('accepts_applications')->default(true)->after('closes_at');
        });

        // ============ 2) حقول نموذج التقديم الديناميكي ============
        Schema::create('job_form_fields', function (Blueprint $table) {
            $table->id();
            // NULL = حقل في النموذج العام المطبّق على كل الوظائف
            $table->foreignId('vacancy_id')->nullable()->constrained('vacancies')->cascadeOnDelete();
            $table->string('key');                                  // المعرّف البرمجي للحقل
            $table->string('label');
            $table->string('type')->default('text');                // انظر JobFormField::TYPES
            $table->string('placeholder')->nullable();
            $table->string('hint')->nullable();
            $table->json('options')->nullable();                    // [{value, label}, ...] للقوائم والاختيارات
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            // الحقول الأساسية مرتبطة بأعمدة حقيقية في job_applications ولا يمكن حذفها
            $table->boolean('is_core')->default(false);
            $table->string('column')->nullable();                   // اسم العمود للحقول الأساسية
            $table->string('width')->default('full');               // full | half
            $table->json('rules')->nullable();                      // {min, max, min_length, max_length, pattern, accept, max_size}
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['vacancy_id', 'sort_order']);
        });

        // ============ 3) طلبات التوظيف ============
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('national_id')->nullable()->after('name');
            $table->string('gender')->nullable()->after('email');
            $table->json('answers')->nullable()->after('cv_file');  // إجابات الحقول الديناميكية
            $table->text('admin_notes')->nullable()->after('notes');
            $table->string('ip_address', 45)->nullable()->after('status');
            $table->timestamp('reviewed_at')->nullable()->after('ip_address');
            $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')
                ->constrained('users')->nullOnDelete();

            $table->index('status');
            $table->index('vacancy_id');
        });

        $this->seedCoreFields();
    }

    /**
     * بذر الحقول الأساسية للنموذج العام — تمثّل الأعمدة الحقيقية في job_applications.
     * موظف الموارد البشرية يستطيع إعادة تسميتها وترتيبها وتفعيل/تعطيل إلزاميتها، لكن لا يحذفها.
     */
    protected function seedCoreFields(): void
    {
        if (DB::table('job_form_fields')->whereNull('vacancy_id')->exists()) {
            return;
        }

        $now = now();
        $genderOptions = json_encode([
            ['value' => 'male', 'label' => 'ذكر'],
            ['value' => 'female', 'label' => 'أنثى'],
        ], JSON_UNESCAPED_UNICODE);

        DB::table('job_form_fields')->insert([
            [
                'vacancy_id' => null, 'key' => 'name', 'label' => 'الاسم الكامل', 'type' => 'text',
                'placeholder' => 'الاسم الرباعي كما في الهوية', 'hint' => null, 'options' => null,
                'is_required' => true, 'is_active' => true, 'is_core' => true, 'column' => 'name',
                'width' => 'full', 'rules' => json_encode(['max_length' => 255]),
                'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'national_id', 'label' => 'رقم الهوية / الإقامة', 'type' => 'national_id',
                'placeholder' => '10 أرقام', 'hint' => null, 'options' => null,
                'is_required' => true, 'is_active' => true, 'is_core' => true, 'column' => 'national_id',
                'width' => 'half', 'rules' => null,
                'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'phone', 'label' => 'رقم الجوال', 'type' => 'phone',
                'placeholder' => '05xxxxxxxx', 'hint' => null, 'options' => null,
                'is_required' => true, 'is_active' => true, 'is_core' => true, 'column' => 'phone',
                'width' => 'half', 'rules' => null,
                'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'email', 'label' => 'البريد الإلكتروني', 'type' => 'email',
                'placeholder' => 'example@mail.com', 'hint' => 'سيصلك عليه رد الجمعية', 'options' => null,
                'is_required' => false, 'is_active' => true, 'is_core' => true, 'column' => 'email',
                'width' => 'half', 'rules' => null,
                'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'gender', 'label' => 'الجنس', 'type' => 'radio',
                'placeholder' => null, 'hint' => null, 'options' => $genderOptions,
                'is_required' => true, 'is_active' => true, 'is_core' => true, 'column' => 'gender',
                'width' => 'half', 'rules' => null,
                'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'cv_file', 'label' => 'السيرة الذاتية', 'type' => 'file',
                'placeholder' => null, 'hint' => 'PDF أو Word — بحد أقصى 5 ميجابايت', 'options' => null,
                'is_required' => true, 'is_active' => true, 'is_core' => true, 'column' => 'cv_file',
                'width' => 'full', 'rules' => json_encode(['accept' => 'pdf,doc,docx', 'max_size' => 5120]),
                'sort_order' => 6, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'vacancy_id' => null, 'key' => 'notes', 'label' => 'نبذة عنك (اختياري)', 'type' => 'textarea',
                'placeholder' => 'اكتب ما يميّزك للوظيفة', 'hint' => null, 'options' => null,
                'is_required' => false, 'is_active' => true, 'is_core' => true, 'column' => 'notes',
                'width' => 'full', 'rules' => json_encode(['max_length' => 2000]),
                'sort_order' => 7, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropIndex(['status']);
            $table->dropIndex(['vacancy_id']);
            $table->dropColumn([
                'national_id', 'gender', 'answers', 'admin_notes',
                'ip_address', 'reviewed_at', 'reviewed_by',
            ]);
        });

        Schema::dropIfExists('job_form_fields');

        Schema::table('vacancies', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'department_id', 'employment_type', 'location', 'positions_count',
                'gender_requirement', 'education_level', 'experience', 'salary_range',
                'responsibilities', 'opens_at', 'closes_at', 'accepts_applications',
            ]);
        });
    }
};
