@extends('admin.layouts.app')

@section('title', 'طلبات التوظيف')

@section('content')
<div class="panel">
    <div class="panel-head">
        <i class="fa-solid fa-file-signature" style="color:var(--primary);font-size:18px;"></i>
        <h2>طلبات التوظيف</h2>
        <span class="form-hint">({{ $applications->total() }})</span>
        <div class="spacer"></div>
        <a href="{{ route('admin.job-applications.export', request()->query()) }}" class="btn btn-light btn-sm">
            <i class="fa-solid fa-file-csv"></i> تصدير CSV
        </a>
    </div>

    {{-- شريط الفلاتر --}}
    <form method="GET" action="{{ route('admin.job-applications.index') }}"
          style="display:flex;flex-wrap:wrap;gap:10px;padding:14px 16px;border-bottom:1px solid #eef1f4;align-items:center;">
        <input type="text" name="q" class="form-control" style="max-width:220px;"
               placeholder="بحث بالاسم / الجوال / الهوية / البريد" value="{{ request('q') }}">

        <select name="vacancy" class="form-control" style="max-width:220px;">
            <option value="">كل الوظائف</option>
            @foreach ($vacancies as $v)
                <option value="{{ $v->id }}" {{ request('vacancy') == $v->id ? 'selected' : '' }}>{{ $v->title }}</option>
            @endforeach
        </select>

        <select name="status" class="form-control" style="max-width:180px;">
            <option value="">كل الحالات</option>
            @foreach ($statuses as $key => $label)
                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> تصفية</button>
        @if (request()->hasAny(['q', 'vacancy', 'status']))
            <a href="{{ route('admin.job-applications.index') }}" class="btn btn-light btn-sm">إلغاء الفلاتر</a>
        @endif
    </form>

    @if ($applications->count() === 0)
        <div class="empty-state">
            <div><i class="fa-regular fa-folder-open"></i></div>
            @if (request()->hasAny(['q', 'vacancy', 'status']))
                لا توجد نتائج مطابقة للفلاتر الحالية.
            @else
                لا توجد طلبات توظيف بعد.
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الجوال</th>
                        <th>الوظيفة</th>
                        <th>السيرة</th>
                        <th>الحالة</th>
                        <th>تاريخ التقديم</th>
                        <th style="width:120px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td>{{ $app->id }}</td>
                            <td>
                                <a href="{{ route('admin.job-applications.show', $app) }}" style="font-weight:700;">{{ $app->name }}</a>
                                @if ($app->gender)<span class="form-hint">({{ $app->gender_label }})</span>@endif
                            </td>
                            <td dir="ltr" style="text-align:right;">{{ $app->phone ?: '—' }}</td>
                            <td>{{ $app->vacancy?->title ?? '—' }}</td>
                            <td>
                                @if ($app->cv_file)
                                    <a href="{{ asset($app->cv_file) }}" target="_blank" class="btn btn-light btn-icon btn-sm" title="تحميل السيرة الذاتية">
                                        <i class="fa-solid fa-file-arrow-down"></i>
                                    </a>
                                @else
                                    <span class="form-hint">—</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badge = ['new' => 'badge-new', 'in_progress' => 'badge-progress', 'shortlisted' => 'badge-progress', 'accepted' => 'badge-on', 'rejected' => 'badge-off', 'closed' => 'badge-closed'][$app->status] ?? 'badge-off';
                                @endphp
                                <span class="badge {{ $badge }}">{{ $app->status_label }}</span>
                            </td>
                            <td><span class="form-hint">{{ $app->created_at?->format('Y-m-d H:i') }}</span></td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('admin.job-applications.show', $app) }}" class="btn btn-light btn-icon btn-sm" title="عرض الطلب">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    @if (auth()->user()->hasPermission('job-applications', 'delete'))
                                        <form method="POST" action="{{ route('admin.job-applications.destroy', $app) }}"
                                              data-confirm="حذف الطلب نهائياً مع سيرته الذاتية؟">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon btn-sm" title="حذف">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $applications->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
