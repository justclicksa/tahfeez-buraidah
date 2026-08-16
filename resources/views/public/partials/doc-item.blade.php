@php
    /** عنصر مستند موحّد: يعرض زر "عرض" داخل الموقع لملفات PDF والصور، وزر تنزيل دائماً */
    $ext = strtolower(pathinfo($doc->file ?? '', PATHINFO_EXTENSION));
    $isPdf = $ext === 'pdf';
    $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    $viewable = $isPdf || $isImg;
    $url = $doc->file ? asset($doc->file) : null;
    $icon = $isPdf ? 'fa-file-pdf' : ($isImg ? 'fa-file-image' : 'fa-file-lines');
@endphp
<div class="doc-item">
    <span class="doc-title">
        <i class="fa-solid {{ $icon }}" style="color: #007497; margin-left: 6px;"></i>
        {{ $doc->title }}
    </span>
    <span class="is-flex is-align-items-center" style="gap: 10px;">
        @if($doc->year)
            <span class="doc-year">{{ $doc->year }}</span>
        @endif
        @if($url)
            @if($viewable)
                <button type="button" class="button is-small is-info doc-view-btn"
                        data-doc-url="{{ $url }}"
                        data-doc-type="{{ $isPdf ? 'pdf' : 'image' }}"
                        data-doc-title="{{ $doc->title }}">
                    <span class="icon is-small"><i class="fas fa-eye"></i></span>
                    <span>عرض</span>
                </button>
            @endif
            <a class="button is-small is-info is-light" href="{{ $url }}" target="_blank" download>
                <span class="icon is-small"><i class="fas fa-download"></i></span>
                <span>تنزيل</span>
            </a>
        @endif
    </span>
</div>
