@extends('admin.layouts.app')

@section('title', 'طلب توظيف — ' . $application->name)

@section('content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:16px;align-items:start;" class="app-show-grid">
    <style>
        @media (max-width: 1000px) { .app-show-grid { grid-template-columns: 1fr !important; } }
        .info-row { display: flex; justify-content: space-between; gap: 10px; padding: 9px 0; border-bottom: 1px dashed #edf1f5; font-size: 14px; }
        .info-row:last-child { border-bottom: none; }
        .info-row .k { color: #6b7a86; white-space: nowrap; }
        .info-row .v { font-weight: 600; text-align: left; overflow-wrap: anywhere; }
    </style>

    <div>
        {{-- البيانات الأساسية --}}
        <div class="panel" style="margin-bottom:16px;">
            <div class="panel-head">
                <i class="fa-regular fa-id-card" style="color:var(--primary);"></i>
                <h2>بيانات المتقدّم</h2>
                <div class="spacer"></div>
                <a href="{{ route('admin.job-applications.index') }}" class="btn btn-light btn-sm"><i class="fa-solid fa-arrow-right"></i> كل الطلبات</a>
            </div>
            <div class="panel-body">
                <div class="info-row"><span class="k">الاسم</span><span class="v">{{ $application->name }}</span></div>
                <div class="info-row"><span class="k">رقم الهوية</span><span class="v" dir="ltr">{{ $application->national_id ?: '—' }}</span></div>
                <div class="info-row"><span class="k">الجوال</span><span class="v" dir="ltr">{{ $application->phone ?: '—' }}</span></div>
                <div class="info-row"><span class="k">البريد الإلكتروني</span><span class="v" dir="ltr">{{ $application->email ?: '—' }}</span></div>
                <div class="info-row"><span class="k">الجنس</span><span class="v">{{ $application->gender_label ?: '—' }}</span></div>
                <div class="info-row"><span class="k">الوظيفة</span><span class="v">{{ $application->vacancy?->title ?? '— (حُذفت الوظيفة)' }}</span></div>
                <div class="info-row"><span class="k">تاريخ التقديم</span><span class="v">{{ $application->created_at?->format('Y-m-d H:i') }}</span></div>
                @if ($application->cv_file)
                    <div class="info-row">
                        <span class="k">السيرة الذاتية</span>
                        <span class="v">
                            <a href="{{ asset($application->cv_file) }}" target="_blank" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-file-arrow-down"></i> عرض / تحميل
                            </a>
                        </span>
                    </div>
                @endif
                @if ($application->notes)
                    <div style="margin-top:12px;">
                        <span class="form-hint">نبذة المتقدّم:</span>
                        <div class="form-control" style="background:#f8fafb;white-space:pre-wrap;min-height:0;">{{ $application->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- الإجابات الديناميكية --}}
        @if (count($application->answers ?? []))
            <div class="panel">
                <div class="panel-head">
                    <i class="fa-solid fa-list-check" style="color:var(--primary);"></i>
                    <h2>إجابات النموذج الإضافية</h2>
                </div>
                <div class="panel-body">
                    @foreach ($application->answers as $answer)
                        <div class="info-row">
                            <span class="k">{{ $answer['label'] ?? $answer['key'] ?? '' }}</span>
                            <span class="v">
                                @php $val = $answer['value'] ?? null; @endphp
                                @if (($answer['type'] ?? '') === 'file' && is_string($val))
                                    <a href="{{ asset($val) }}" target="_blank"><i class="fa-solid fa-paperclip"></i> فتح الملف</a>
                                @elseif (is_array($val))
                                    {{ implode('، ', $val) }}
                                @else
                                    {{ $val !== null && $val !== '' ? $val : '—' }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- المعالجة الإدارية --}}
    <div class="panel">
        <div class="panel-head">
            <i class="fa-solid fa-clipboard-check" style="color:var(--primary);"></i>
            <h2>معالجة الطلب</h2>
        </div>
        <div class="panel-body">
            @if (auth()->user()->hasPermission('job-applications', 'edit'))
                <form method="POST" action="{{ route('admin.job-applications.update', $application) }}">
                    @csrf @method('PUT')

                    <div class="form-group" style="margin-bottom:12px;">
                        <label for="status">حالة الطلب</label>
                        <select id="status" name="status" class="form-control">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" {{ $application->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom:12px;">
                        <label for="admin_notes">ملاحظات داخلية (لا تظهر للمتقدّم)</label>
                        <textarea id="admin_notes" name="admin_notes" class="form-control" rows="4">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fa-solid fa-floppy-disk"></i> حفظ المعالجة
                    </button>
                </form>
            @else
                <div class="info-row"><span class="k">الحالة</span><span class="v">{{ $application->status_label }}</span></div>
                @if ($application->admin_notes)
                    <div class="form-control" style="background:#f8fafb;white-space:pre-wrap;min-height:0;">{{ $application->admin_notes }}</div>
                @endif
            @endif

            @if ($application->reviewed_at)
                <p class="form-hint" style="margin-top:12px;">
                    <i class="fa-regular fa-clock"></i>
                    آخر معالجة: {{ $application->reviewed_at->format('Y-m-d H:i') }}
                    @if ($application->reviewer) بواسطة {{ $application->reviewer->name }} @endif
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
