@extends('admin.layouts.app')

@section('title', 'الصفحات المخصّصة')

@section('content')
<div class="panel">
    <div class="panel-head">
        <h2><i class="fa-solid fa-file-lines"></i> الصفحات المخصّصة</h2>
        <span class="form-hint">أنشئ صفحات بمحتوى حر واربطها بالقائمة</span>
        <div class="spacer"></div>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> إضافة صفحة</a>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead>
                <tr><th>العنوان</th><th>الرابط</th><th>مفعّلة</th><th>إجراءات</th></tr>
            </thead>
            <tbody>
                @forelse ($pages as $page)
                    <tr>
                        <td><strong>{{ $page->title }}</strong></td>
                        <td class="form-hint">
                            <a href="{{ url('/p/' . $page->slug) }}" target="_blank">/p/{{ $page->slug }} <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        </td>
                        <td>
                            @if($page->is_active)
                                <span class="badge" style="background:#e9f7ee;color:#1aa779;">مفعّلة</span>
                            @else
                                <span class="badge" style="background:#fdecef;color:#e0566f;">معطّلة</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-light btn-icon btn-sm"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" style="display:inline" onsubmit="return confirm('حذف هذه الصفحة؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-icon btn-sm"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">لا توجد صفحات بعد.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:12px 16px;">{{ $pages->links() }}</div>
</div>
@endsection
