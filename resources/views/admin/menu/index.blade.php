@extends('admin.layouts.app')

@section('title', 'إدارة القوائم')

@section('content')
<div class="panel">
    <div class="panel-head">
        <h2><i class="fa-solid fa-bars-staggered"></i> إدارة القائمة العلوية</h2>
        <span class="form-hint">تحكّم بترتيب التبويبات وإضافتها وتفعيلها</span>
        <div class="spacer"></div>
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> إضافة تبويب</a>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>الترتيب</th>
                    <th>العنوان</th>
                    <th>الوجهة</th>
                    <th>مفعّل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->sort_order }}</td>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td class="form-hint">
                            @if($item->children->count())
                                قائمة منسدلة ({{ $item->children->count() }} عناصر)
                            @else
                                {{ $item->type }} : {{ $item->value ?: '—' }}
                            @endif
                        </td>
                        <td>
                            @if($item->is_active)
                                <span class="badge" style="background:#e9f7ee;color:#1aa779;">مفعّل</span>
                            @else
                                <span class="badge" style="background:#fdecef;color:#e0566f;">معطّل</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.menu.edit', $item) }}" class="btn btn-light btn-icon btn-sm"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" style="display:inline" onsubmit="return confirm('حذف هذا العنصر وكل عناصره الفرعية؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-icon btn-sm"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @foreach($item->children as $child)
                        <tr>
                            <td class="form-hint">{{ $child->sort_order }}</td>
                            <td style="padding-inline-start:28px;"><i class="fa-solid fa-turn-up fa-rotate-90" style="color:#9aa7b4;"></i> {{ $child->title }}</td>
                            <td class="form-hint">{{ $child->type }} : {{ $child->value ?: '—' }}</td>
                            <td>
                                @if($child->is_active)
                                    <span class="badge" style="background:#e9f7ee;color:#1aa779;">مفعّل</span>
                                @else
                                    <span class="badge" style="background:#fdecef;color:#e0566f;">معطّل</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.menu.edit', $child) }}" class="btn btn-light btn-icon btn-sm"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.menu.destroy', $child) }}" style="display:inline" onsubmit="return confirm('حذف هذا العنصر؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-icon btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="5" class="empty-state">لا توجد عناصر. أضف أول تبويب.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="form-hint" style="padding:12px 16px;">لإعادة الترتيب: عدّل قيمة "الترتيب" في كل عنصر (الأصغر يظهر أولاً).</p>
</div>
@endsection
