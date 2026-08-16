<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlbumPhoto;
use App\Models\PhotoAlbum;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * إدارة صور المواضيع المرفوعة يدوياً (رفع متعدّد، ترتيب، حذف)،
 * ومعاينة/تحديث محتوى مواضيع Google Drive.
 */
class AlbumPhotoController extends Controller
{
    protected function guard(string $action): void
    {
        abort_unless(auth()->user()?->hasPermission('photo-albums', $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index(GoogleDriveService $drive, PhotoAlbum $album)
    {
        $this->guard('view');

        $driveImages = $album->isDrive() ? $drive->images($album->drive_folder_url) : [];

        return view('admin.photos.album-photos', [
            'album' => $album,
            'photos' => $album->photos,
            'driveImages' => $driveImages,
            'driveConfigured' => $drive->isConfigured(),
            'driveFolderId' => $drive->extractFolderId($album->drive_folder_url),
        ]);
    }

    public function store(Request $request, PhotoAlbum $album)
    {
        $this->guard('edit');

        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'image|max:8192',
        ], [], ['images.*' => 'الصورة']);

        $dir = public_path('uploads/album-photos');
        File::ensureDirectoryExists($dir);

        $sort = (int) $album->photos()->max('sort_order');

        foreach ($request->file('images') as $file) {
            $name = date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);

            $album->photos()->create([
                'image' => 'uploads/album-photos/' . $name,
                'sort_order' => ++$sort,
            ]);
        }

        return back()->with('success', 'تم رفع الصور بنجاح.');
    }

    public function update(Request $request, PhotoAlbum $album, AlbumPhoto $photo)
    {
        $this->guard('edit');
        abort_unless($photo->album_id === $album->id, 404);

        $photo->update($request->validate([
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]));

        return back()->with('success', 'تم حفظ بيانات الصورة.');
    }

    public function destroy(PhotoAlbum $album, AlbumPhoto $photo)
    {
        $this->guard('delete');
        abort_unless($photo->album_id === $album->id, 404);

        if (Str::startsWith($photo->image, 'uploads/')) {
            $full = public_path($photo->image);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
        $photo->delete();

        return back()->with('success', 'تم حذف الصورة.');
    }

    /** إفراغ التخزين المؤقت لمجلد Drive حتى تظهر الصور المضافة حديثاً فوراً */
    public function refresh(GoogleDriveService $drive, PhotoAlbum $album)
    {
        $this->guard('edit');

        $drive->forget($album->drive_folder_url);

        return back()->with('success', 'تم تحديث محتوى المجلد من Google Drive.');
    }
}
