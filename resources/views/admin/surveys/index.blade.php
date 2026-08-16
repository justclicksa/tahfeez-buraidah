@extends('survey.layout')

@section('title', 'نماذج المسح الأمني — تحفيظ بريدة')
@section('brand-title', 'نماذج المسح الأمني')
@section('brand-sub', 'النماذج المُعبّأة — تحفيظ بريدة')

@section('header-actions')
    <a class="admin-access-btn" href="{{ route('admin.dashboard') }}" title="لوحة تحكم الموقع">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
        لوحة الموقع
    </a>
    <a class="admin-access-btn" href="{{ route('survey.show') }}" title="العودة للاستمارة">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
        الاستمارة
    </a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button class="admin-access-btn" type="submit" title="تسجيل الخروج">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>
            خروج
        </button>
    </form>
@endsection

@section('content')
<main class="wrap" id="adminRoot"
      data-index="{{ route('admin.surveys.api.index') }}"
      data-base="{{ url('/admin/surveys/api') }}"
      data-settings="{{ route('admin.surveys.settings.index') }}">

    {{-- ===== قائمة النماذج ===== --}}
    <div id="adminListView">
        <div class="card">
            <div class="card-body">
                <div class="admin-toolbar">
                    <div class="admin-count" id="adminCount">{{ $total ? "إجمالي النماذج: $total" : 'لا توجد نماذج بعد' }}</div>
                    <div class="admin-toolbar-actions">
                        <input type="search" id="adminSearch" placeholder="بحث بالاسم أو رقم الهوية أو الجوال…">
                        <button class="btn btn-ghost" id="adminExport" type="button" title="تصدير كل النماذج إلى Excel"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg> تصدير Excel</button>
                        <button class="btn btn-ghost" id="adminSettingsBtn" type="button" title="تحديد الحقول الإجبارية"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg> الإعدادات</button>
                        <button class="btn btn-ghost" id="adminRefresh" type="button" title="تحديث"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 11-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg> تحديث</button>
                    </div>
                </div>
                <div class="admin-table-wrap">
                    <table class="admin-table" id="adminTable">
                        <thead>
                            <tr><th>م</th><th>الاسم الكامل</th><th>رقم الهوية</th><th>الجوال</th><th>تاريخ التعبئة</th><th>إجراءات</th></tr>
                        </thead>
                        <tbody id="adminTableBody"></tbody>
                    </table>
                    <div class="admin-empty" id="adminEmpty">جارٍ التحميل…</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== تفاصيل نموذج واحد ===== --}}
    <div id="adminDetailView" style="display:none">
        <button class="btn btn-ghost admin-back" id="adminBack" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> رجوع للقائمة</button>

        <div class="card">
            <div class="card-body">
                <div class="admin-detail-grid">
                    {{-- العمود الأيمن: التعديل + الوسائط --}}
                    <div>
                        <h4 class="admin-sec-title">تعديل بيانات المستخدم</h4>
                        <div id="adminEditFields" class="admin-fields"></div>

                        <div class="admin-dates">
                            <div class="field">
                                <label>تاريخ الميلاد (هجري)</label>
                                <div class="hijri-picker" data-name="adminBirthDate" data-years="birth">
                                    <select class="hp-day"></select><select class="hp-month"></select><select class="hp-year"></select>
                                </div>
                            </div>
                            <div class="field">
                                <label>انتهاء الهوية (هجري)</label>
                                <div class="hijri-picker" data-name="adminIdExpiry" data-years="exp">
                                    <select class="hp-day"></select><select class="hp-month"></select><select class="hp-year"></select>
                                </div>
                            </div>
                        </div>

                        <div class="admin-edit-actions">
                            <button class="btn btn-primary" id="adminSaveEdit" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg> حفظ التعديلات</button>
                            <button class="btn btn-danger" id="adminDelete" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg> حذف النموذج</button>
                        </div>

                        <div class="admin-media">
                            <div class="admin-media-item">
                                <h4 class="admin-sec-title">التوقيع</h4>
                                <div class="admin-media-box">
                                    <span class="admin-idphoto-empty" id="adminSigEmpty">لا يوجد توقيع.</span>
                                    <img id="adminSigImg" alt="التوقيع" style="display:none">
                                </div>
                                <div class="admin-media-actions">
                                    <label class="btn btn-ghost admin-file-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg> استبدال<input type="file" accept="image/*" id="adminSigInput" hidden></label>
                                    <button class="btn btn-danger" id="adminSigClear" type="button">مسح</button>
                                </div>
                            </div>
                            <div class="admin-media-item">
                                <h4 class="admin-sec-title">الصورة الشخصية</h4>
                                <div class="admin-media-box">
                                    <span class="admin-idphoto-empty" id="adminPhotoEmpty">لا توجد صورة.</span>
                                    <img id="adminPhotoImg" alt="الصورة الشخصية" style="display:none">
                                </div>
                                <div class="admin-media-actions">
                                    <label class="btn btn-ghost admin-file-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg> استبدال<input type="file" accept="image/*" id="adminPhotoInput" hidden></label>
                                    <button class="btn btn-danger" id="adminPhotoClear" type="button">مسح</button>
                                </div>
                            </div>
                        </div>

                        <h4 class="admin-sec-title" style="margin-top:22px">صورة الهوية</h4>
                        <div class="admin-idphoto" id="adminIdPhotoBox">
                            <div class="admin-idphoto-empty" id="adminIdPhotoEmpty">لم يُرفق صورة هوية.</div>
                            <img id="adminIdPhoto" alt="صورة الهوية" style="display:none">
                        </div>
                        <div class="admin-media-actions" style="margin-top:10px">
                            <label class="btn btn-ghost admin-file-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg> استبدال/إضافة<input type="file" accept="image/*" id="adminIdReplace" hidden></label>
                            <button class="btn btn-danger" id="adminIdClear" type="button">مسح</button>
                        </div>
                        <div class="admin-idphoto-actions" id="adminIdPhotoActions" style="display:none">
                            <button class="btn btn-ghost" id="adminIdView" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> عرض الصورة</button>
                            <button class="btn btn-primary" id="adminIdPdf" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg> تحميل الهوية PDF</button>
                        </div>
                    </div>

                    {{-- العمود الأيسر: النموذج الرسمي بالختم --}}
                    <div>
                        <h4 class="admin-sec-title">النموذج الرسمي (بالختم)</h4>
                        <div class="doc-scroll" id="adminDocScroll"></div>
                        <div class="admin-doc-actions">
                            <button class="btn btn-primary" id="adminPdf" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M7 10l5 5 5-5"/><path d="M12 15V3"/></svg> تحميل PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== إعدادات الحقول الإجبارية ===== --}}
    <div id="adminSettingsView" style="display:none">
        <button class="btn btn-ghost admin-back" id="settingsBack" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg> رجوع للقائمة</button>
        <div class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg></span>
                <h3>الحقول الإجبارية في الاستمارة</h3>
            </div>
            <div class="card-body">
                <p class="t-small" style="margin-bottom:16px">فعّل الحقول التي تريد جعلها <b>إلزامية</b> على مُعبّئ الاستمارة (نصوص وصور وتوقيع). الحقول المميّزة بقفل 🔒 إلزامية دائماً ولا يمكن تغييرها. تُطبَّق التغييرات على الاستمارة فور الحفظ.</p>
                <div id="settingsGroups"></div>
                <div class="admin-edit-actions">
                    <button class="btn btn-primary" id="settingsSave" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg> حفظ الإعدادات</button>
                    <button class="btn btn-ghost" id="settingsReset" type="button">إعادة التحميل</button>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- قالب الاستمارة الرسمية (مخفي — يُستنسخ لبناء النسخة بالختم) --}}
<div style="position:fixed;left:-99999px;top:0;pointer-events:none" aria-hidden="true">
    @include('survey.partials.official-doc')
</div>
@endsection
