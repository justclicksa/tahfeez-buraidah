<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /** المسارات العامة المتاحة للربط بها */
    public static function routeOptions(): array
    {
        return [
            'home' => 'الرئيسية',
            'about' => 'من نحن',
            'organize' => 'التنظيم والمقرات',
            'transparency' => 'الحوكمة والشفافية',
            'departments' => 'الإدارات التعليمية',
            'imams' => 'أئمة بريدة',
            'services' => 'بوابة الخدمات',
            'media.center' => 'المركز الإعلامي',
            'news.index' => 'الأخبار',
            'awards' => 'الجوائز والإنجازات',
            'stats' => 'الأرقام والإحصائيات',
            'videos' => 'الفيديوهات',
            'photos' => 'مركز الصور',
            'jobs' => 'الوظائف',
            'volunteer' => 'التطوع',
            'visit-request' => 'طلب زيارة',
            'complaints' => 'الشكاوى والاقتراحات',
            'donate.accounts' => 'أرقام الحسابات',
            'donate.shops' => 'المتاجر الإلكترونية',
            'survey.show' => 'استمارة المسح الأمني',
        ];
    }

    protected function guard(string $action): void
    {
        abort_unless(auth()->user()?->hasPermission('menu', $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index()
    {
        $this->guard('view');
        $items = MenuItem::topLevel()->with('children')->get();

        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        $this->guard('create');
        return view('admin.menu.form', [
            'item' => new MenuItem(['type' => 'route', 'is_active' => true]),
            'parents' => MenuItem::topLevel()->get(),
            'routes' => static::routeOptions(),
            'pages' => Page::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->guard('create');
        $data = $this->validated($request);
        MenuItem::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'تمت إضافة العنصر بنجاح.');
    }

    public function edit(MenuItem $menu)
    {
        $this->guard('edit');
        return view('admin.menu.form', [
            'item' => $menu,
            'parents' => MenuItem::topLevel()->where('id', '!=', $menu->id)->get(),
            'routes' => static::routeOptions(),
            'pages' => Page::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menu)
    {
        $this->guard('edit');
        $data = $this->validated($request);
        // منع جعل العنصر ابناً لنفسه
        if (($data['parent_id'] ?? null) == $menu->id) {
            $data['parent_id'] = null;
        }
        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'تم حفظ التغييرات.');
    }

    public function destroy(MenuItem $menu)
    {
        $this->guard('delete');
        $menu->children()->delete();
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'تم الحذف بنجاح.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:route,url,page',
            'value' => 'nullable|string|max:500',
            'parent_id' => 'nullable|exists:menu_items,id',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
