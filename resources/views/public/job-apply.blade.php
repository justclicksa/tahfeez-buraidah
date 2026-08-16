@extends('public.layouts.app')

@section('title', 'التقديم على وظيفة' . ($vacancy ? ' — ' . $vacancy->title : ''))

@push('styles')
    <meta name="description" content="نموذج التقديم الإلكتروني على الوظائف الشاغرة في جمعية تحفيظ القرآن الكريم بمحافظة بريدة.">
    <link rel="stylesheet" href="{{ asset('assets/css/jobs.css') }}?v=20260803">
@endpush

@section('content')

    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('jobs') }}">التوظيف</a></li>
                        <li class="is-active"><span aria-current="page">التقديم على وظيفة</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">التقديم على وظيفة</h1>
        </div>
    </div>

    <section class="section">
        <div class="container job-apply-container">

            @if (session('success'))
                <div class="notification is-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="notification is-warning">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="notification is-danger">
                    يرجى تصحيح الأخطاء الموضحة أسفل الحقول ثم إعادة الإرسال.
                </div>
            @endif

            @if ($vacancy)
                <div class="job-apply-head">
                    <div>
                        <p class="job-apply-head-label">تتقدّم الآن على وظيفة:</p>
                        <h2 class="job-apply-head-title">{{ $vacancy->title }}</h2>
                        @if ($vacancy->department_name)
                            <p class="job-apply-head-dept">{{ $vacancy->department_name }}</p>
                        @endif
                    </div>
                    <a href="{{ route('jobs.show', $vacancy->id) }}" class="job-details-link">تفاصيل الوظيفة</a>
                </div>
            @endif

            @if ($vacancies->isEmpty())
                <div class="jobs-empty">
                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                    <p class="jobs-empty-title">لا توجد وظائف يُستقبل التقديم عليها حالياً</p>
                    <a href="{{ route('jobs') }}" class="details-button">العودة لصفحة التوظيف</a>
                </div>
            @else
                <form method="POST" action="{{ route('jobs.apply.store') }}" enctype="multipart/form-data" dir="rtl" novalidate>
                    @csrf

                    {{-- اختيار الوظيفة --}}
                    <div class="field">
                        <label class="label" for="vacancy_id">الوظيفة <span class="job-req">*</span></label>
                        <div class="control">
                            <div class="select is-fullwidth @error('vacancy_id') is-danger @enderror">
                                <select name="vacancy_id" id="vacancy_id" required
                                        onchange="if (this.value) window.location.href = '{{ url('/jobs/apply') }}/' + this.value;">
                                    <option value="" {{ $vacancy ? '' : 'selected' }} disabled>اختر الوظيفة</option>
                                    @foreach ($vacancies as $v)
                                        <option value="{{ $v->id }}" {{ ($vacancy?->id) === $v->id ? 'selected' : '' }}>{{ $v->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @error('vacancy_id')<p class="help is-danger">{{ $message }}</p>@enderror
                        @if (! $vacancy)
                            <p class="help">اختر الوظيفة أولاً ليظهر نموذج التقديم الخاص بها.</p>
                        @endif
                    </div>

                    @if ($vacancy)
                        <div class="job-form-grid">
                            @foreach ($fields as $field)
                                @php
                                    $name = $formService->inputName($field);      // اسم الإدخال في الطلب
                                    $htmlName = $field->is_core ? $field->column : 'fields[' . $field->key . ']';
                                    $errKey = $name;                              // مفتاح رسائل الأخطاء (بالنقطة)
                                    $oldVal = old($name);
                                    $isHalf = ($field->width ?? 'full') === 'half';
                                @endphp

                                @if ($field->type === 'section')
                                    <h3 class="job-form-section">{{ $field->label }}</h3>
                                    @continue
                                @endif

                                <div class="field {{ $isHalf ? 'is-half' : 'is-full' }}">
                                    <label class="label" for="jf_{{ $field->key }}">
                                        {{ $field->label }}
                                        @if ($field->is_required)<span class="job-req">*</span>@endif
                                    </label>

                                    <div class="control">
                                        @switch($field->type)
                                            @case('textarea')
                                                <textarea id="jf_{{ $field->key }}" name="{{ $htmlName }}" rows="4"
                                                          class="textarea @error($errKey) is-danger @enderror"
                                                          placeholder="{{ $field->placeholder }}"
                                                          @if($field->is_required) required @endif>{{ $oldVal }}</textarea>
                                                @break

                                            @case('select')
                                                <div class="select is-fullwidth @error($errKey) is-danger @enderror">
                                                    <select id="jf_{{ $field->key }}" name="{{ $htmlName }}" @if($field->is_required) required @endif>
                                                        <option value="">— اختر —</option>
                                                        @foreach ($field->options ?? [] as $opt)
                                                            <option value="{{ $opt['value'] }}" {{ $oldVal === $opt['value'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @break

                                            @case('radio')
                                                <div class="job-choice-group" id="jf_{{ $field->key }}">
                                                    @foreach ($field->options ?? [] as $opt)
                                                        <label class="radio job-choice">
                                                            <input type="radio" name="{{ $htmlName }}" value="{{ $opt['value'] }}"
                                                                   {{ $oldVal === $opt['value'] ? 'checked' : '' }}
                                                                   @if($field->is_required) required @endif>
                                                            {{ $opt['label'] }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @break

                                            @case('checkbox')
                                                <div class="job-choice-group" id="jf_{{ $field->key }}">
                                                    @foreach ($field->options ?? [] as $opt)
                                                        <label class="checkbox job-choice">
                                                            <input type="checkbox" name="{{ $htmlName }}[]" value="{{ $opt['value'] }}"
                                                                   {{ in_array($opt['value'], (array) ($oldVal ?? []), true) ? 'checked' : '' }}>
                                                            {{ $opt['label'] }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @break

                                            @case('file')
                                                @php $accept = collect(explode(',', $field->rules['accept'] ?? 'pdf,doc,docx'))->map(fn ($e) => '.' . trim($e))->implode(','); @endphp
                                                <div class="file has-name is-fullwidth job-file @error($errKey) is-danger @enderror">
                                                    <label class="file-label" style="width:100%;">
                                                        <input class="file-input" type="file" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                               accept="{{ $accept }}" @if($field->is_required) required @endif
                                                               onchange="this.closest('.file').querySelector('.file-name').textContent = this.files[0]?.name || 'لم يتم اختيار ملف';">
                                                        <span class="file-cta">
                                                            <span class="file-icon"><i class="fa-solid fa-upload" aria-hidden="true"></i></span>
                                                            <span class="file-label">اختر ملفاً…</span>
                                                        </span>
                                                        <span class="file-name">لم يتم اختيار ملف</span>
                                                    </label>
                                                </div>
                                                @break

                                            @case('date')
                                                <input type="date" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror"
                                                       value="{{ $oldVal }}" @if($field->is_required) required @endif>
                                                @break

                                            @case('number')
                                                <input type="number" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror"
                                                       placeholder="{{ $field->placeholder }}" value="{{ $oldVal }}"
                                                       @isset($field->rules['min']) min="{{ $field->rules['min'] }}" @endisset
                                                       @isset($field->rules['max']) max="{{ $field->rules['max'] }}" @endisset
                                                       @if($field->is_required) required @endif>
                                                @break

                                            @case('email')
                                                <input type="email" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror" dir="ltr" style="text-align:right;"
                                                       placeholder="{{ $field->placeholder }}" value="{{ $oldVal }}"
                                                       @if($field->is_required) required @endif>
                                                @break

                                            @case('phone')
                                                <input type="tel" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror" dir="ltr" style="text-align:right;"
                                                       placeholder="{{ $field->placeholder ?: '05xxxxxxxx' }}" value="{{ $oldVal }}"
                                                       pattern="05[0-9]{8}" inputmode="numeric" maxlength="10"
                                                       @if($field->is_required) required @endif>
                                                @break

                                            @case('national_id')
                                                <input type="text" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror" dir="ltr" style="text-align:right;"
                                                       placeholder="{{ $field->placeholder ?: '10 أرقام' }}" value="{{ $oldVal }}"
                                                       pattern="[0-9]{10}" inputmode="numeric" maxlength="10"
                                                       @if($field->is_required) required @endif>
                                                @break

                                            @default
                                                <input type="text" id="jf_{{ $field->key }}" name="{{ $htmlName }}"
                                                       class="input @error($errKey) is-danger @enderror"
                                                       placeholder="{{ $field->placeholder }}" value="{{ $oldVal }}"
                                                       @if($field->is_required) required @endif>
                                        @endswitch
                                    </div>

                                    @if ($field->hint)
                                        <p class="help">{{ $field->hint }}</p>
                                    @endif
                                    @error($errKey)
                                        <p class="help is-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="field is-grouped is-grouped-right" style="margin-top: 1.5rem;">
                            <div class="control">
                                <button class="button is-link job-submit-btn" type="submit">
                                    <i class="fa-solid fa-paper-plane" aria-hidden="true" style="margin-left:8px;"></i> إرسال الطلب
                                </button>
                            </div>
                            <div class="control">
                                <a href="{{ route('jobs') }}" class="button is-light">إلغاء</a>
                            </div>
                        </div>
                    @endif
                </form>
            @endif

        </div>
    </section>

@endsection
