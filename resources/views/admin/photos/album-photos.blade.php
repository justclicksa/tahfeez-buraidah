@extends('admin.layouts.app')

@section('title', 'صور: ' . $album->title)

@section('content')
<style>
    .ph-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; }
    .ph-item { border: 1px solid #e3e8ee; border-radius: 10px; overflow: hidden; background: #fff; }
    .ph-item img { width: 100%; aspect-ratio: 1/1; object-fit: cover; display: block; background: #f2f5f8; }
    .ph-item-body { padding: 8px; display: flex; gap: 6px; align-items: center; }
    .ph-item-body .form-control { padding: 5px 8px; font-size: 12px; }
    .ph-drop {
        border: 2px dashed #cfd8e0; border-radius: 12px; padding: 26px; text-align: center;
        background: #fafcfd; cursor: pointer; transition: border-color .2s, background .2s;
    }
    .ph-drop:hover, .ph-drop.is-over { border-color: var(--primary); background: #f2f8fb; }
    .ph-drop i { font-size: 30px; color: #b8c4ce; display: block; margin-bottom: 8px; }
    .ph-count { font-size: 12px; color: #6b7a86; margin-top: 8px; }
    .ph-status { display: flex; align-items: center; gap: 8px; font-size: 13px; padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; }
    .ph-ok { background: #eaf7ee; color: #1d6f38; }
    .ph-warn { background: #fff8e6; color: #8a6100; }
</style>

<div class="panel">
    <div class="panel-head">
        <i class="fa-solid fa-images" style="color:var(--primary);font-size:18px;"></i>
        <h2>صور الموضوع: {{ $album->title }}</h2>
        <span class="badge {{ $album->is_active ? 'badge-on' : 'badge-off' }}">{{ $album->is_active ? 'منشور' : 'مخفي' }}</span>
        <div class="spacer"></div>
        <a href="{{ route('photos.album', $album->id) }}" target="_blank" class="btn btn-light btn-sm">
            <i class="fa-solid fa-up-right-from-square"></i> معاينة في الموقع
        </a>
        <a href="{{ route('admin.resource.edit', ['photo-albums', $album->id]) }}" class="btn btn-light btn-sm">
            <i class="fa-solid fa-pen"></i> تعديل بيانات الموضوع
        </a>
        <a href="{{ route('admin.resource.index', 'photo-albums') }}" class="btn btn-light btn-sm">
            <i class="fa-solid fa-arrow-right"></i> كل المواضيع
        </a>
    </div>

    <div class="panel-body">

        {{-- ============ موضوع مصدره Google Drive ============ --}}
        @if ($album->isDrive())

            @if (! $driveFolderId)
                <div class="ph-status ph-warn">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    لم يُضبط رابط مجلد Google Drive لهذا الموضوع —
                    <a href="{{ route('admin.resource.edit', ['photo-albums', $album->id]) }}">أضِف الرابط من صفحة التعديل</a>.
                </div>
            @elseif (! $driveConfigured)
                <div class="ph-status ph-warn">
                    <i class="fa-solid fa-key"></i>
                    مفتاح Google Drive API غير مُدخل، لذلك يُعرض المجلد في الموقع بالوضع المبسّط (إطار Google).
                    <a href="{{ route('admin.settings.edit') }}">أدخل المفتاح من إعدادات الموقع</a> ليظهر المعرض الكامل داخل الموقع.
                </div>
            @elseif (count($driveImages))
                <div class="ph-status ph-ok">
                    <i class="fa-solid fa-circle-check"></i>
                    تم قراءة <b>{{ count($driveImages) }}</b> صورة من المجلد، وتُعرض داخل الموقع مباشرة دون انتقال الزائر إلى Google Drive.
                </div>
            @else
                <div class="ph-status ph-warn">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    تعذّر قراءة صور المجلد. تأكّد من مشاركته بـ «أي شخص لديه الرابط — مُشاهد» وأن المفتاح يسمح بواجهة Drive API.
                </div>
            @endif

            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
                <form method="POST" action="{{ route('admin.album-photos.refresh', $album->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-rotate"></i> تحديث المحتوى من Drive
                    </button>
                </form>
                @if ($driveFolderId)
                    <a href="https://drive.google.com/drive/folders/{{ $driveFolderId }}" target="_blank" class="btn btn-light btn-sm">
                        <i class="fa-brands fa-google-drive"></i> فتح المجلد في Drive
                    </a>
                @endif
                <span class="form-hint" style="align-self:center;">
                    يُحدَّث المحتوى تلقائياً كل ساعة — اضغط «تحديث» لرؤية الصور المضافة حالاً.
                </span>
            </div>

            @if (count($driveImages))
                <div class="ph-grid">
                    @foreach ($driveImages as $img)
                        <div class="ph-item">
                            <img src="{{ $img['thumb'] }}" alt="{{ $img['name'] }}" loading="lazy" referrerpolicy="no-referrer">
                            <div class="ph-item-body">
                                <span class="form-hint" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $img['name'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        {{-- ============ موضوع صوره مرفوعة من اللوحة ============ --}}
        @else

            @if (auth()->user()->hasPermission('photo-albums', 'edit'))
                <form method="POST" action="{{ route('admin.album-photos.store', $album->id) }}" enctype="multipart/form-data"
                      id="uploadForm" style="margin-bottom:20px;">
                    @csrf
                    <label class="ph-drop" id="dropZone" for="imagesInput">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <b>اسحب الصور هنا أو اضغط للاختيار</b>
                        <div class="ph-count" id="fileCount">يمكن اختيار عدة صور دفعة واحدة — بحد أقصى 8 ميجابايت للصورة</div>
                        <input type="file" id="imagesInput" name="images[]" accept="image/*" multiple hidden>
                    </label>
                    <div style="margin-top:10px;">
                        <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                            <i class="fa-solid fa-upload"></i> رفع الصور
                        </button>
                    </div>
                </form>
            @endif

            @if ($photos->isEmpty())
                <div class="empty-state">
                    <div><i class="fa-regular fa-image"></i></div>
                    لا توجد صور في هذا الموضوع بعد.
                </div>
            @else
                <div class="ph-grid">
                    @foreach ($photos as $photo)
                        <div class="ph-item">
                            <img src="{{ asset($photo->image) }}" alt="{{ $photo->caption }}" loading="lazy">
                            <div class="ph-item-body">
                                <form method="POST" action="{{ route('admin.album-photos.update', [$album->id, $photo->id]) }}"
                                      style="display:flex;gap:6px;flex:1;">
                                    @csrf @method('PUT')
                                    <input type="text" name="caption" class="form-control" placeholder="تعليق"
                                           value="{{ $photo->caption }}" style="flex:1;min-width:0;">
                                    <input type="number" name="sort_order" class="form-control" title="الترتيب"
                                           value="{{ $photo->sort_order }}" style="width:58px;">
                                    <button type="submit" class="btn btn-light btn-icon btn-sm" title="حفظ"><i class="fa-solid fa-check"></i></button>
                                </form>
                                @if (auth()->user()->hasPermission('photo-albums', 'delete'))
                                    <form method="POST" action="{{ route('admin.album-photos.destroy', [$album->id, $photo->id]) }}"
                                          data-confirm="حذف هذه الصورة نهائياً؟">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-icon btn-sm" title="حذف"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var input = document.getElementById('imagesInput');
        if (!input) return;

        var drop = document.getElementById('dropZone');
        var count = document.getElementById('fileCount');
        var btn = document.getElementById('uploadBtn');

        function refresh() {
            var n = input.files.length;
            btn.disabled = n === 0;
            count.textContent = n ? ('تم اختيار ' + n + ' صورة — اضغط «رفع الصور»') : 'يمكن اختيار عدة صور دفعة واحدة — بحد أقصى 8 ميجابايت للصورة';
        }

        input.addEventListener('change', refresh);

        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-over'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-over'); });
        });
        drop.addEventListener('drop', function (e) {
            input.files = e.dataTransfer.files;
            refresh();
        });
    })();
</script>
@endsection
