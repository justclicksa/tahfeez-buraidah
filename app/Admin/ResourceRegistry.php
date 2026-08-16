<?php

namespace App\Admin;

use App\Models\Alert;
use App\Models\AssemblyMember;
use App\Models\Award;
use App\Models\BankAccount;
use App\Models\BoardMember;
use App\Models\Competition;
use App\Models\Complaint;
use App\Models\ContentBlock;
use App\Models\Department;
use App\Models\Document;
use App\Models\Founder;
use App\Models\Imam;
use App\Models\JobApplication;
use App\Models\MediaSection;
use App\Models\News;
use App\Models\Partner;
use App\Models\Program;
use App\Models\ProgramBadge;
use App\Models\Slider;
use App\Models\Statistic;
use App\Models\Store;
use App\Models\TeamMember;
use App\Models\Vacancy;
use App\Models\Video;
use App\Models\VisitRequest;
use App\Models\VolunteerApplication;
use App\Models\VolunteerOpportunity;

/**
 * السجل المركزي لكل وحدات لوحة التحكم.
 * كل وحدة تُعرّف: النموذج، الحقول، أعمدة الجدول، قواعد التحقق، والمجموعة في القائمة الجانبية.
 */
class ResourceRegistry
{
    public static function all(): array
    {
        $statuses = ['new' => 'جديد', 'in_progress' => 'قيد المعالجة', 'closed' => 'مغلق'];

        return [
            // ============ التنبيهات والإعلانات ============
            'alerts' => [
                'singular' => 'تنبيه', 'plural' => 'شريط التنبيهات', 'icon' => 'fa-solid fa-bullhorn', 'group' => 'site',
                'model' => Alert::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'content', 'label' => 'النص', 'type' => 'text'],
                    ['key' => 'link', 'label' => 'الرابط', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'content', 'label' => 'نص التنبيه', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'link', 'label' => 'رابط عند النقر (اختياري)', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'full' => true],
                    ['name' => 'bg_color', 'label' => 'لون الخلفية', 'type' => 'color', 'default' => '#007497'],
                    ['name' => 'text_color', 'label' => 'لون النص', 'type' => 'color', 'default' => '#ffffff'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل (يظهر في أعلى الموقع)', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'program-badges' => [
                'singular' => 'قالب شعار', 'plural' => 'شعارات البرامج (شعار عائم)', 'icon' => 'fa-solid fa-ribbon', 'group' => 'site',
                'model' => ProgramBadge::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'image', 'label' => 'القالب', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'link', 'label' => 'الرابط', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'اسم القالب (للتمييز داخلياً)', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'full' => true],
                    ['name' => 'image', 'label' => 'صورة القالب', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'link', 'label' => 'رابط عند النقر', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'تفعيل هذا القالب (يُلغي تفعيل غيره تلقائياً)', 'type' => 'boolean', 'default' => false],
                ],
            ],

            // ============ محتوى الصفحة الرئيسية ============
            'sliders' => [
                'singular' => 'شريحة', 'plural' => 'شرائح السلايدر', 'icon' => 'fa-solid fa-images', 'group' => 'home',
                'model' => Slider::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'image', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'video', 'label' => 'فيديو', 'type' => 'bool'],
                    ['key' => 'sort_order', 'label' => 'الترتيب', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'subtitle', 'label' => 'النص الفرعي', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'image', 'label' => 'الصورة', 'type' => 'image', 'rules' => 'nullable|image|max:6144', 'hint' => 'تُعرض إذا لم يُرفع فيديو. ينصح بمقاس عريض (مثال: 1600×600).'],
                    ['name' => 'video', 'label' => 'مقطع فيديو (mp4) — اختياري', 'type' => 'file', 'rules' => 'nullable|file|mimes:mp4,webm,ogg|max:38912', 'accept' => 'video/mp4,video/webm,video/ogg,.mp4,.webm,.ogg', 'full' => true, 'hint' => 'عند رفعه يُعرض بدل الصورة ويُشغّل تلقائياً بلا صوت. الحد الأقصى ~38 ميجابايت (يفضّل مقطع قصير ومضغوط).'],
                    ['name' => 'button_text', 'label' => 'نص الزر', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'button_url', 'label' => 'رابط الزر', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'statistics' => [
                'singular' => 'إحصائية', 'plural' => 'الأرقام والإحصائيات', 'icon' => 'fa-solid fa-chart-simple', 'group' => 'home',
                'model' => Statistic::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'icon', 'label' => 'الأيقونة', 'type' => 'image'],
                    ['key' => 'value', 'label' => 'القيمة', 'type' => 'text'],
                    ['key' => 'label', 'label' => 'البيان', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'value', 'label' => 'القيمة', 'type' => 'text', 'rules' => 'required|string|max:100'],
                    ['name' => 'label', 'label' => 'البيان', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'icon', 'label' => 'الأيقونة (صورة)', 'type' => 'image', 'rules' => 'nullable|image|max:2048'],
                    ['name' => 'category', 'label' => 'الفئة', 'type' => 'select', 'options' => ['home' => 'الصفحة الرئيسية', 'general' => 'صفحة الأرقام'], 'default' => 'home'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'partners' => [
                'singular' => 'شريك', 'plural' => 'شركاء النجاح', 'icon' => 'fa-solid fa-handshake', 'group' => 'home',
                'model' => Partner::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'logo', 'label' => 'الشعار', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'logo', 'label' => 'الشعار', 'type' => 'image', 'rules' => 'nullable|image|max:2048'],
                    ['name' => 'url', 'label' => 'الرابط', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'awards' => [
                'singular' => 'جائزة', 'plural' => 'جوائز التميز', 'icon' => 'fa-solid fa-medal', 'group' => 'home',
                'model' => Award::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'image', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'image', 'label' => 'الصورة', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'competitions' => [
                'singular' => 'مسابقة', 'plural' => 'المسابقات والمراكز', 'icon' => 'fa-solid fa-trophy', 'group' => 'home',
                'model' => Competition::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'name', 'label' => 'المسابقة', 'type' => 'text'],
                    ['key' => 'branch', 'label' => 'الفرع', 'type' => 'text'],
                    ['key' => 'rank', 'label' => 'المركز', 'type' => 'text'],
                    ['key' => 'type', 'label' => 'النوع', 'type' => 'map', 'map' => ['local' => 'محلية', 'international' => 'دولية']],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'اسم المسابقة', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'branch', 'label' => 'الفرع', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'rank', 'label' => 'المركز', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'type', 'label' => 'النوع', 'type' => 'select', 'options' => ['local' => 'محلية', 'international' => 'دولية'], 'default' => 'local'],
                    ['name' => 'year', 'label' => 'السنة', 'type' => 'text', 'rules' => 'nullable|string|max:20'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            // ============ المركز الإعلامي ============
            'news' => [
                'singular' => 'خبر', 'plural' => 'الأخبار', 'icon' => 'fa-solid fa-newspaper', 'group' => 'media',
                'model' => News::class, 'order' => 'sort_order',
                'share_url' => fn ($item) => $item->slug ? route('news.show', $item->slug) : null,
                'columns' => [
                    ['key' => 'image', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'published_at', 'label' => 'تاريخ النشر', 'type' => 'date'],
                    ['key' => 'is_published', 'label' => 'منشور', 'type' => 'bool'],
                    ['key' => 'is_unlisted', 'label' => 'بالرابط', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'excerpt', 'label' => 'المقتطف (نبذة مختصرة)', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'body', 'label' => 'النص الكامل', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'image', 'label' => 'صورة الخبر', 'type' => 'image', 'rules' => 'nullable|image|max:6144'],
                    ['name' => 'published_at', 'label' => 'تاريخ النشر', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_published', 'label' => 'منشور (يظهر في قائمة الأخبار)', 'type' => 'boolean', 'default' => true],
                    ['name' => 'is_unlisted', 'label' => 'متاح بالرابط المباشر', 'type' => 'boolean', 'default' => false, 'hint' => 'عند تفعيله يُفتح الخبر لمن يملك الرابط حتى لو كان «منشور» مُطفأ — ولا يظهر في القوائم ولا في نتائج البحث.'],
                    ['name' => 'share_link', 'label' => 'الرابط المباشر', 'type' => 'share-link', 'full' => true],
                ],
            ],

            'videos' => [
                'singular' => 'فيديو', 'plural' => 'الإنتاج المرئي', 'icon' => 'fa-solid fa-video', 'group' => 'media',
                'model' => Video::class, 'order' => 'sort_order',
                'share_url' => fn ($item) => route('videos.show', $item->id),
                'columns' => [
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'category', 'label' => 'التصنيف', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'منشور', 'type' => 'bool'],
                    ['key' => 'is_unlisted', 'label' => 'بالرابط', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'category', 'label' => 'التصنيف', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'youtube_url', 'label' => 'رابط يوتيوب', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true, 'hint' => 'مثال: https://www.youtube.com/embed/XXXXXXXXXXX'],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'منشور (يظهر في مكتبة الفيديو)', 'type' => 'boolean', 'default' => true],
                    ['name' => 'is_unlisted', 'label' => 'متاح بالرابط المباشر', 'type' => 'boolean', 'default' => false, 'hint' => 'عند تفعيله يُشاهَد المقطع لمن يملك الرابط حتى لو كان «منشور» مُطفأ — ولا يظهر في المكتبة ولا في نتائج البحث.'],
                    ['name' => 'share_link', 'label' => 'الرابط المباشر', 'type' => 'share-link', 'full' => true],
                ],
            ],

            'photo-albums' => [
                'singular' => 'موضوع مصوّر', 'plural' => 'مركز الصور', 'icon' => 'fa-solid fa-images', 'group' => 'media',
                'model' => \App\Models\PhotoAlbum::class, 'order' => 'sort_order',
                'share_url' => fn ($item) => route('photos.album', $item->id),
                'columns' => [
                    ['key' => 'cover_image', 'label' => 'الغلاف', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'source_type_label', 'label' => 'المصدر', 'type' => 'text'],
                    ['key' => 'event_date', 'label' => 'التاريخ', 'type' => 'date'],
                    ['key' => 'is_active', 'label' => 'منشور', 'type' => 'bool'],
                    ['key' => 'is_unlisted', 'label' => 'بالرابط', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'عنوان الموضوع', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'category', 'label' => 'التصنيف', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'cover_image', 'label' => 'صورة الغلاف', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['name' => 'event_date', 'label' => 'تاريخ المناسبة', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'source_type', 'label' => 'مصدر الصور', 'type' => 'select', 'options' => \App\Models\PhotoAlbum::SOURCE_TYPES, 'default' => 'drive'],
                    ['name' => 'drive_folder_url', 'label' => 'رابط مجلد Google Drive', 'type' => 'text', 'rules' => 'nullable|string|max:500', 'full' => true, 'hint' => 'شارك المجلد بـ «أي شخص لديه الرابط — مُشاهد»، ثم الصق الرابط هنا. يُستخدم فقط عند اختيار المصدر «مجلد Google Drive».'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'منشور (يظهر في مركز الصور)', 'type' => 'boolean', 'default' => true],
                    ['name' => 'is_unlisted', 'label' => 'متاح بالرابط المباشر', 'type' => 'boolean', 'default' => false, 'hint' => 'عند تفعيله يُفتح الموضوع لمن يملك الرابط حتى لو كان «منشور» مُطفأ — ولا يظهر في القوائم ولا في نتائج البحث.'],
                    ['name' => 'share_link', 'label' => 'الرابط المباشر', 'type' => 'share-link', 'full' => true],
                ],
            ],

            'media-sections' => [
                'singular' => 'قسم إعلامي', 'plural' => 'أقسام المركز الإعلامي', 'icon' => 'fa-solid fa-photo-film', 'group' => 'media',
                'model' => MediaSection::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'link', 'label' => 'الرابط', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'icon', 'label' => 'أيقونة (Font Awesome)', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'hint' => 'مثال: fa-solid fa-newspaper'],
                    ['name' => 'link', 'label' => 'الرابط', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            // ============ عن الجمعية ============
            'content-blocks' => [
                'singular' => 'كتلة محتوى', 'plural' => 'كتل المحتوى (الرؤية والرسالة)', 'icon' => 'fa-solid fa-align-right', 'group' => 'about',
                'model' => ContentBlock::class, 'order' => 'sort_order', 'creatable' => false, 'deletable' => false,
                'columns' => [
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'key', 'label' => 'المعرّف', 'type' => 'text'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'body', 'label' => 'النص', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                ],
            ],

            'founders' => [
                'singular' => 'مؤسس', 'plural' => 'المؤسسون', 'icon' => 'fa-solid fa-user-tie', 'group' => 'about',
                'model' => Founder::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'is_deceased', 'label' => 'رحمه الله', 'type' => 'bool'],
                    ['key' => 'sort_order', 'label' => 'الترتيب', 'type' => 'text'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'is_deceased', 'label' => 'متوفّى (يُعرض: رحمه الله)', 'type' => 'boolean', 'default' => false],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ],
            ],

            'board-members' => [
                'singular' => 'عضو مجلس', 'plural' => 'مجلس الإدارة', 'icon' => 'fa-solid fa-users-gear', 'group' => 'about',
                'model' => BoardMember::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'photo', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'position', 'label' => 'المنصب', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'position', 'label' => 'المنصب', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'photo', 'label' => 'الصورة', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'team-members' => [
                'singular' => 'عضو فريق', 'plural' => 'فريق العمل', 'icon' => 'fa-solid fa-people-group', 'group' => 'about',
                'model' => TeamMember::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'photo', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'position', 'label' => 'المنصب', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'position', 'label' => 'المنصب', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'photo', 'label' => 'الصورة', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'assembly-members' => [
                'singular' => 'عضو عمومية', 'plural' => 'الجمعية العمومية', 'icon' => 'fa-solid fa-users', 'group' => 'about',
                'model' => AssemblyMember::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'sort_order', 'label' => 'الترتيب', 'type' => 'text'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ],
            ],

            'imams' => [
                'singular' => 'إمام', 'plural' => 'أئمة بريدة', 'icon' => 'fa-solid fa-mosque', 'group' => 'about',
                'model' => Imam::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'photo', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'mosque_name', 'label' => 'المسجد', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'اسم الإمام', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'photo', 'label' => 'صورة الإمام (اختياري)', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'audio', 'label' => 'الملف الصوتي (تلاوة)', 'type' => 'file', 'rules' => 'nullable|file|mimes:mp3,wav,ogg,m4a,aac|max:20480', 'hint' => 'صيغ مدعومة: mp3, wav, ogg, m4a'],
                    ['name' => 'mosque_name', 'label' => 'اسم المسجد', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'mosque_location', 'label' => 'رابط موقع المسجد (خرائط جوجل)', 'type' => 'text', 'rules' => 'nullable|string|max:500', 'full' => true, 'hint' => 'انسخ رابط الموقع من خرائط جوجل'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'departments' => [
                'singular' => 'إدارة تعليمية', 'plural' => 'الإدارات التعليمية', 'icon' => 'fa-solid fa-building-columns', 'group' => 'about',
                'model' => Department::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'logo', 'label' => 'الشعار', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'slug', 'label' => 'المعرّف (slug)', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'logo', 'label' => 'الشعار', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'stats', 'label' => 'الإحصائيات', 'type' => 'repeater', 'full' => true,
                     'subfields' => [['name' => 'label', 'label' => 'البيان'], ['name' => 'value', 'label' => 'القيمة']]],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'programs' => [
                'singular' => 'برنامج', 'plural' => 'البرامج والمشاريع', 'icon' => 'fa-solid fa-diagram-project', 'group' => 'about',
                'model' => Program::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'image', 'label' => 'الصورة', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'اسم البرنامج', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'image', 'label' => 'الصورة', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'stats', 'label' => 'الإحصائيات', 'type' => 'repeater', 'full' => true,
                     'subfields' => [['name' => 'label', 'label' => 'البيان'], ['name' => 'value', 'label' => 'القيمة']]],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            // ============ الخدمات ============
            'vacancies' => [
                'singular' => 'وظيفة', 'plural' => 'الوظائف الشاغرة', 'icon' => 'fa-solid fa-briefcase', 'group' => 'services',
                'model' => Vacancy::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'title', 'label' => 'المسمى', 'type' => 'text'],
                    ['key' => 'department_name', 'label' => 'الإدارة', 'type' => 'text'],
                    ['key' => 'employment_type_label', 'label' => 'الدوام', 'type' => 'text'],
                    ['key' => 'closes_at', 'label' => 'يغلق في', 'type' => 'date'],
                    ['key' => 'is_active', 'label' => 'متاحة', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'المسمى الوظيفي', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'department', 'label' => 'الإدارة (نص حر)', 'type' => 'text', 'rules' => 'nullable|string|max:255', 'hint' => 'أو اختر إدارة تعليمية من القائمة التالية'],
                    ['name' => 'department_id', 'label' => 'الإدارة التعليمية', 'type' => 'select', 'rules' => 'nullable', 'options' => ['' => '— بدون —'] + \App\Models\Department::orderBy('sort_order')->pluck('name', 'id')->all()],
                    ['name' => 'employment_type', 'label' => 'نوع الدوام', 'type' => 'select', 'rules' => 'nullable', 'options' => ['' => '— غير محدد —'] + Vacancy::EMPLOYMENT_TYPES],
                    ['name' => 'location', 'label' => 'موقع العمل', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'positions_count', 'label' => 'عدد الشواغر', 'type' => 'number', 'rules' => 'nullable|integer|min:1', 'default' => 1],
                    ['name' => 'gender_requirement', 'label' => 'الوظيفة متاحة لـ', 'type' => 'select', 'rules' => 'nullable', 'options' => Vacancy::GENDER_REQUIREMENTS, 'default' => 'any'],
                    ['name' => 'education_level', 'label' => 'المؤهل المطلوب', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'experience', 'label' => 'الخبرة المطلوبة', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'salary_range', 'label' => 'نطاق الراتب (اختياري)', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'description', 'label' => 'الوصف الوظيفي', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'responsibilities', 'label' => 'المهام والمسؤوليات (كل مهمة في سطر)', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'requirements', 'label' => 'المتطلبات (كل متطلب في سطر)', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'opens_at', 'label' => 'يفتح التقديم في', 'type' => 'date', 'rules' => 'nullable|date'],
                    ['name' => 'closes_at', 'label' => 'يغلق التقديم في', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:opens_at'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'accepts_applications', 'label' => 'استقبال طلبات التقديم', 'type' => 'boolean', 'default' => true],
                    ['name' => 'is_active', 'label' => 'متاحة (تظهر في الموقع)', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'volunteer-opportunities' => [
                'singular' => 'فرصة تطوع', 'plural' => 'فرص التطوع', 'icon' => 'fa-solid fa-hands-holding-child', 'group' => 'services',
                'model' => VolunteerOpportunity::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'متاحة', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'rules' => 'nullable|string', 'full' => true],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'متاحة', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'bank-accounts' => [
                'singular' => 'حساب بنكي', 'plural' => 'الحسابات البنكية', 'icon' => 'fa-solid fa-building-columns', 'group' => 'services',
                'model' => BankAccount::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'name', 'label' => 'الحساب', 'type' => 'text'],
                    ['key' => 'account_number', 'label' => 'رقم الحساب', 'type' => 'text'],
                    ['key' => 'iban', 'label' => 'الآيبان', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'اسم الحساب', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'bank_name', 'label' => 'اسم البنك', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    ['name' => 'account_number', 'label' => 'رقم الحساب', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'iban', 'label' => 'رقم الآيبان', 'type' => 'text', 'rules' => 'nullable|string|max:100'],
                    ['name' => 'bank_logo', 'label' => 'شعار البنك', 'type' => 'image', 'rules' => 'nullable|image|max:2048'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'stores' => [
                'singular' => 'متجر', 'plural' => 'المتاجر الإلكترونية', 'icon' => 'fa-solid fa-store', 'group' => 'services',
                'model' => Store::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'logo', 'label' => 'الشعار', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'url', 'label' => 'الرابط', 'type' => 'text'],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'اسم المتجر', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'url', 'label' => 'رابط المتجر', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    ['name' => 'logo', 'label' => 'الشعار', 'type' => 'image', 'rules' => 'nullable|image|max:3072'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            'documents' => [
                'singular' => 'وثيقة', 'plural' => 'الوثائق (اللوائح والقوائم المالية)', 'icon' => 'fa-solid fa-file-pdf', 'group' => 'services',
                'model' => Document::class, 'order' => 'sort_order',
                'columns' => [
                    ['key' => 'title', 'label' => 'العنوان', 'type' => 'text'],
                    ['key' => 'category', 'label' => 'التصنيف', 'type' => 'map', 'map' => ['regulations' => 'اللوائح والسياسات', 'financial' => 'القوائم المالية', 'plans_operational' => 'الخطط التشغيلية', 'plans_strategic' => 'الخطط الاستراتيجية', 'committees' => 'اللجان', 'satisfaction' => 'قياسات الرضا']],
                    ['key' => 'is_active', 'label' => 'مفعّل', 'type' => 'bool'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'العنوان', 'type' => 'text', 'rules' => 'required|string|max:255', 'full' => true],
                    ['name' => 'category', 'label' => 'التصنيف', 'type' => 'select', 'options' => ['regulations' => 'اللوائح والسياسات', 'financial' => 'القوائم المالية', 'plans_operational' => 'الخطط التشغيلية', 'plans_strategic' => 'الخطط الاستراتيجية', 'committees' => 'اللجان', 'satisfaction' => 'قياسات الرضا'], 'default' => 'regulations'],
                    ['name' => 'year', 'label' => 'السنة', 'type' => 'text', 'rules' => 'nullable|string|max:20'],
                    ['name' => 'file', 'label' => 'الملف (PDF أو صورة)', 'type' => 'file', 'rules' => 'nullable|file|mimes:pdf,doc,docx,xlsx,jpg,jpeg,png,webp|max:10240', 'hint' => 'ملفات PDF والصور تُعرض داخل الموقع مباشرة.'],
                    ['name' => 'sort_order', 'label' => 'الترتيب', 'type' => 'number', 'rules' => 'nullable|integer'],
                    ['name' => 'is_active', 'label' => 'مفعّل', 'type' => 'boolean', 'default' => true],
                ],
            ],

            // ============ صناديق الوارد (قراءة + تحديث الحالة) ============
            'complaints' => [
                'singular' => 'شكوى', 'plural' => 'الشكاوى والاقتراحات', 'icon' => 'fa-solid fa-comment-dots', 'group' => 'inbox',
                'model' => Complaint::class, 'order' => 'id', 'creatable' => false,
                'columns' => [
                    ['key' => 'full_name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'contact_number', 'label' => 'رقم التواصل', 'type' => 'text'],
                    ['key' => 'user_type_label', 'label' => 'النوع', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'الحالة', 'type' => 'status'],
                    ['key' => 'created_at', 'label' => 'التاريخ', 'type' => 'date'],
                ],
                'fields' => [
                    ['name' => 'full_name', 'label' => 'الاسم', 'type' => 'static'],
                    ['name' => 'contact_number', 'label' => 'رقم التواصل', 'type' => 'static'],
                    ['name' => 'user_type_label', 'label' => 'نوع المستخدم', 'type' => 'static'],
                    ['name' => 'message', 'label' => 'الرسالة', 'type' => 'static', 'full' => true],
                    ['name' => 'status', 'label' => 'الحالة', 'type' => 'select', 'options' => $statuses],
                ],
            ],

            'visit-requests' => [
                'singular' => 'طلب زيارة', 'plural' => 'طلبات الزيارة', 'icon' => 'fa-solid fa-door-open', 'group' => 'inbox',
                'model' => VisitRequest::class, 'order' => 'id', 'creatable' => false,
                'columns' => [
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'organization', 'label' => 'الجهة', 'type' => 'text'],
                    ['key' => 'contact_number', 'label' => 'رقم التواصل', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'الحالة', 'type' => 'status'],
                    ['key' => 'created_at', 'label' => 'التاريخ', 'type' => 'date'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'static'],
                    ['name' => 'contact_number', 'label' => 'رقم التواصل', 'type' => 'static'],
                    ['name' => 'email', 'label' => 'البريد الإلكتروني', 'type' => 'static'],
                    ['name' => 'organization', 'label' => 'الجهة', 'type' => 'static'],
                    ['name' => 'purpose', 'label' => 'هدف الزيارة', 'type' => 'static', 'full' => true],
                    ['name' => 'status', 'label' => 'الحالة', 'type' => 'select', 'options' => $statuses],
                ],
            ],

            'volunteer-applications' => [
                'singular' => 'طلب تطوع', 'plural' => 'طلبات التطوع', 'icon' => 'fa-solid fa-hand-holding-heart', 'group' => 'inbox',
                'model' => VolunteerApplication::class, 'order' => 'id', 'creatable' => false,
                'columns' => [
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'national_id', 'label' => 'رقم الهوية', 'type' => 'text'],
                    ['key' => 'phone', 'label' => 'الجوال', 'type' => 'text'],
                    ['key' => 'gender_label', 'label' => 'الجنس', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'الحالة', 'type' => 'status'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'static'],
                    ['name' => 'national_id', 'label' => 'رقم الهوية', 'type' => 'static'],
                    ['name' => 'phone', 'label' => 'رقم الجوال', 'type' => 'static'],
                    ['name' => 'gender_label', 'label' => 'الجنس', 'type' => 'static'],
                    ['name' => 'status', 'label' => 'الحالة', 'type' => 'select', 'options' => $statuses],
                ],
            ],

            // تُدار عبر شاشة مخصّصة (JobApplicationController) — هذا التعريف للصلاحيات والقائمة الجانبية
            'job-applications' => [
                'singular' => 'طلب توظيف', 'plural' => 'طلبات التوظيف', 'icon' => 'fa-solid fa-file-signature', 'group' => 'inbox',
                'model' => JobApplication::class, 'order' => 'id', 'creatable' => false,
                'columns' => [
                    ['key' => 'name', 'label' => 'الاسم', 'type' => 'text'],
                    ['key' => 'phone', 'label' => 'الجوال', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'الحالة', 'type' => 'status'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'الاسم', 'type' => 'static'],
                    ['name' => 'phone', 'label' => 'رقم الجوال', 'type' => 'static'],
                    ['name' => 'status', 'label' => 'الحالة', 'type' => 'select', 'options' => JobApplication::STATUSES],
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    public static function keys(): array
    {
        return array_keys(static::all());
    }

    public static function groups(): array
    {
        return [
            'site' => 'التنبيهات والإعلانات',
            'home' => 'محتوى الصفحة الرئيسية',
            'media' => 'المركز الإعلامي',
            'about' => 'عن الجمعية',
            'services' => 'الخدمات',
            'inbox' => 'صناديق الوارد',
        ];
    }
}
