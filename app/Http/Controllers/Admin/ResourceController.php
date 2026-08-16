<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResourceController extends Controller
{
    protected function config(string $resource): array
    {
        $config = ResourceRegistry::get($resource);
        abort_if($config === null, 404);
        $config['key'] = $resource;
        $config['creatable'] = $config['creatable'] ?? true;
        $config['deletable'] = $config['deletable'] ?? true;

        return $config;
    }

    /** يتحقق من صلاحية المستخدم لإجراء معيّن على الوحدة */
    protected function guard(string $resource, string $action): void
    {
        abort_unless(auth()->user()?->hasPermission($resource, $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index(string $resource)
    {
        $this->guard($resource, 'view');
        $config = $this->config($resource);
        $model = $config['model'];
        $order = $config['order'] ?? 'id';

        $query = $model::query();
        if ($order === 'id') {
            $query->orderByDesc('id');
        } else {
            $query->orderBy($order)->orderBy('id');
        }

        $items = $query->paginate(15);

        return view('admin.resource.index', compact('config', 'items', 'resource'));
    }

    public function create(string $resource)
    {
        $this->guard($resource, 'create');
        $config = $this->config($resource);
        abort_unless($config['creatable'], 403);
        $item = new $config['model'];

        return view('admin.resource.create', compact('config', 'item', 'resource'));
    }

    public function store(Request $request, string $resource)
    {
        $this->guard($resource, 'create');
        $config = $this->config($resource);
        abort_unless($config['creatable'], 403);

        $data = $this->validateAndExtract($request, $config);
        $config['model']::create($data);

        return redirect()
            ->route('admin.resource.index', $resource)
            ->with('success', 'تمت الإضافة بنجاح.');
    }

    public function edit(string $resource, $id)
    {
        $this->guard($resource, 'edit');
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        return view('admin.resource.edit', compact('config', 'item', 'resource'));
    }

    public function update(Request $request, string $resource, $id)
    {
        $this->guard($resource, 'edit');
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        $data = $this->validateAndExtract($request, $config, $item);
        $item->update($data);

        return redirect()
            ->route('admin.resource.index', $resource)
            ->with('success', 'تم الحفظ بنجاح.');
    }

    public function destroy(string $resource, $id)
    {
        $this->guard($resource, 'delete');
        $config = $this->config($resource);
        abort_unless($config['deletable'], 403);
        $item = $config['model']::findOrFail($id);

        // حذف الملفات المرفوعة المملوكة (داخل uploads فقط)
        foreach ($config['fields'] as $field) {
            if (in_array($field['type'], ['image', 'file'])) {
                $this->deleteUploaded($item->{$field['name']} ?? null);
            }
        }
        $item->delete();

        return redirect()
            ->route('admin.resource.index', $resource)
            ->with('success', 'تم الحذف بنجاح.');
    }

    /**
     * تحقق من المدخلات واستخراج البيانات القابلة للحفظ (مع معالجة الملفات والمنطقية والمكررات).
     */
    protected function validateAndExtract(Request $request, array $config, $item = null): array
    {
        $rules = [];
        foreach ($config['fields'] as $field) {
            // الأنواع العرضية فقط: لا تُحفظ ولا يُتحقق منها
            if (in_array($field['type'] ?? '', ['static', 'share-link'], true)) {
                continue;
            }
            if (isset($field['rules'])) {
                $rules[$field['name']] = $field['rules'];
            }
            if ($field['type'] === 'select' && isset($field['options'])) {
                $rules[$field['name']] = ($rules[$field['name']] ?? 'nullable') . '|in:' . implode(',', array_keys($field['options']));
            }
        }
        $validated = $request->validate($rules);

        if (($config['key'] ?? null) === 'sliders') {
            $this->validateSliderMediaChoice($request, $item);
        }

        $data = [];
        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'] ?? 'text';

            switch ($type) {
                case 'static':
                case 'share-link':
                    break;

                case 'boolean':
                    $data[$name] = $request->boolean($name);
                    break;

                case 'image':
                case 'file':
                    if ($request->hasFile($name)) {
                        $this->deleteUploaded($item?->{$name});
                        $data[$name] = $this->storeUpload($request->file($name), $config['key']);
                    }
                    break;

                case 'repeater':
                    $rows = $request->input($name, []);
                    $clean = [];
                    foreach ((array) $rows as $row) {
                        $row = array_filter($row, fn ($v) => $v !== null && $v !== '');
                        if (! empty($row)) {
                            $clean[] = $row;
                        }
                    }
                    $data[$name] = $clean;
                    break;

                case 'number':
                    $value = $request->input($name);
                    $data[$name] = ($value === null || $value === '')
                        ? (int) ($field['default'] ?? 0)
                        : (int) $value;
                    break;

                case 'select':
                    // الخيار الفارغ «— بدون —» يُحفظ NULL (يلزم لأعمدة المفاتيح الأجنبية)
                    $value = $request->input($name);
                    $data[$name] = ($value === '' || $value === null)
                        ? ($field['default'] ?? null)
                        : $value;
                    break;

                default:
                    $value = array_key_exists($name, $validated)
                        ? $validated[$name]
                        : $request->input($name);
                    // الحقول النصية الفارغة غير المطلوبة: اتركها فارغة بدل null حيث يلزم العمود قيمة
                    if ($value === null && ! empty($field['default'])) {
                        $value = $field['default'];
                    }
                    $data[$name] = $value;
            }
        }

        return $data;
    }

    protected function validateSliderMediaChoice(Request $request, $item = null): void
    {
        $hasNewMedia = $request->hasFile('image') || $request->hasFile('video');
        $hasExistingMedia = filled($item?->image) || filled($item?->video);

        if (! $hasNewMedia && ! $hasExistingMedia) {
            throw ValidationException::withMessages([
                'image' => 'ارفع صورة أو فيديو للشريحة.',
            ]);
        }
    }

    protected function storeUpload($file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);
        File::ensureDirectoryExists($dir);
        $name = date('Ymd_His') . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    protected function deleteUploaded(?string $path): void
    {
        // نحذف فقط الملفات المرفوعة عبر اللوحة (داخل uploads)، لا أصول الموقع الأصلية
        if ($path && Str::startsWith($path, 'uploads/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
