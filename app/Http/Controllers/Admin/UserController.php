<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public const ACTIONS = ['view' => 'عرض', 'create' => 'إضافة', 'edit' => 'تعديل', 'delete' => 'حذف'];

    /** كتالوج الوحدات القابلة للتصريح مجمّعة حسب القسم */
    public static function permissionCatalog(): array
    {
        $catalog = [];
        $all = ResourceRegistry::all();
        foreach (ResourceRegistry::groups() as $gk => $gl) {
            $items = [];
            foreach ($all as $key => $cfg) {
                if (($cfg['group'] ?? null) === $gk) {
                    $items[$key] = $cfg['plural'];
                }
            }
            if ($items) {
                $catalog[$gl] = $items;
            }
        }
        $catalog['بناء الموقع'] = ['menu' => 'القوائم والتبويبات', 'pages' => 'الصفحات المخصّصة'];
        $catalog['المسح الأمني'] = ['surveys' => 'نماذج المسح الأمني'];
        $catalog['النظام'] = ['settings' => 'إعدادات الموقع'];

        return $catalog;
    }

    /** كل مفاتيح الوحدات المسموح بها (لتنقية المدخلات) */
    protected static function allowedResourceKeys(): array
    {
        $keys = [];
        foreach (static::permissionCatalog() as $items) {
            $keys = array_merge($keys, array_keys($items));
        }

        return $keys;
    }

    /** يستخرج مصفوفة الصلاحيات المنقّاة من الطلب */
    protected function extractPermissions(Request $request): array
    {
        $allowedKeys = static::allowedResourceKeys();
        $allowedActions = array_keys(static::ACTIONS);
        $perms = [];
        foreach ((array) $request->input('permissions', []) as $res => $actions) {
            if (! in_array($res, $allowedKeys, true)) {
                continue;
            }
            $clean = array_values(array_intersect((array) $actions, $allowedActions));
            if ($clean) {
                $perms[$res] = $clean;
            }
        }

        return $perms;
    }

    public function index()
    {
        $users = User::orderBy('id')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', [
            'user' => new User,
            'catalog' => static::permissionCatalog(),
            'permActions' => static::ACTIONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', Password::min(8)],
            'role' => 'required|in:admin,editor',
            'is_active' => 'nullable|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $data['permissions'] = $this->extractPermissions($request);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'تمت إضافة المستخدم.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
            'catalog' => static::permissionCatalog(),
            'permActions' => static::ACTIONS,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', Password::min(8)],
            'role' => 'required|in:admin,editor',
            'is_active' => 'nullable|boolean',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['permissions'] = $this->extractPermissions($request);
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'تم تحديث المستخدم.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك الحالي.');
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'تم حذف المستخدم.');
    }
}
