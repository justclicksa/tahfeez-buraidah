<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PageController extends Controller
{
    protected function guard(string $action): void
    {
        abort_unless(auth()->user()?->hasPermission('pages', $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index()
    {
        $this->guard('view');
        $pages = Page::orderBy('sort_order')->orderBy('id')->paginate(20);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $this->guard('create');
        return view('admin.pages.form', ['item' => new Page(['is_active' => true, 'blocks' => []])]);
    }

    public function store(Request $request)
    {
        $this->guard('create');
        $data = $this->validateAndExtract($request, new Page());
        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'تمت إضافة الصفحة بنجاح.');
    }

    public function edit(Page $page)
    {
        $this->guard('edit');
        return view('admin.pages.form', ['item' => $page]);
    }

    public function update(Request $request, Page $page)
    {
        $this->guard('edit');
        $data = $this->validateAndExtract($request, $page);
        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'تم حفظ الصفحة بنجاح.');
    }

    public function destroy(Page $page)
    {
        $this->guard('delete');
        foreach (($page->blocks ?? []) as $block) {
            if (in_array($block['type'] ?? '', ['image', 'pdf'])) {
                $this->deleteUpload($block['src'] ?? null);
            }
        }
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'تم حذف الصفحة.');
    }

    protected function validateAndExtract(Request $request, Page $page): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $blocks = json_decode($request->input('blocks_json', '[]'), true);
        $blocks = is_array($blocks) ? $blocks : [];

        // خريطة البلوكات القديمة للحفاظ على الملفات المرفوعة سابقاً
        $oldByUid = collect($page->blocks ?? [])->keyBy('uid');
        $uploads = $request->file('upload', []);

        foreach ($blocks as &$block) {
            $uid = $block['uid'] ?? null;
            if (in_array($block['type'] ?? '', ['image', 'pdf'])) {
                $existing = $uid ? ($oldByUid[$uid]['src'] ?? null) : null;
                if ($uid && isset($uploads[$uid])) {
                    $this->deleteUpload($existing);
                    $block['src'] = $this->storeUpload($uploads[$uid]);
                } else {
                    $block['src'] = $existing;
                }
            }
        }
        unset($block);

        // حذف ملفات البلوكات التي أُزيلت
        $newUids = collect($blocks)->pluck('uid')->filter()->all();
        foreach (($page->blocks ?? []) as $old) {
            if (in_array($old['type'] ?? '', ['image', 'pdf'])
                && ! in_array($old['uid'] ?? '', $newUids)) {
                $this->deleteUpload($old['src'] ?? null);
            }
        }

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? null,
            'content' => $validated['content'] ?? null,
            'blocks' => $blocks,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    protected function storeUpload($file): string
    {
        $dir = public_path('uploads/pages');
        File::ensureDirectoryExists($dir);
        $name = date('Ymd_His') . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'uploads/pages/' . $name;
    }

    protected function deleteUpload(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
