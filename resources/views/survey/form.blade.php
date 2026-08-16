@extends('survey.layout')

@section('title', 'استمارة المعلومات الشخصية — المسح الأمني')
@section('brand-title', 'استمارة المعلومات الشخصية')
@section('brand-sub', 'المسح الأمني — تحفيظ بريدة')

@php($req = $fieldConfig['required'])

@section('content')
<script>window.FORM_CONFIG = { required: @json($fieldConfig['required']) };</script>
<main class="wrap">

    <div class="intro">
        <div class="txt">
            <h2>تعبئة الاستمارة الإلكترونية</h2>
            <p>أدخل بياناتك بدقّة؛ تُحفظ لدى الإدارة وتُعبَّأ الاستمارة الرسمية تلقائياً مع توقيعك الإلكتروني. الحقول المميّزة بـ <span class="req">*</span> إلزامية.</p>
        </div>
    </div>

    <form id="mainForm" novalidate data-action="{{ route('survey.store') }}">

        {{-- ====== البيانات الشخصية ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></span>
                <h3>البيانات الشخصية</h3><span class="num">1</span>
            </div>
            <div class="card-body">
                <div class="grid">
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg> الاسم الأول @if($req['firstName'])<span class="req">*</span>@endif</label>
                        <input type="text" name="firstName" placeholder="الاسم الأول" autocomplete="given-name">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg> اسم الأب @if($req['fatherName'])<span class="req">*</span>@endif</label>
                        <input type="text" name="fatherName" placeholder="اسم الأب">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg> اسم الجد @if($req['grandName'])<span class="req">*</span>@endif</label>
                        <input type="text" name="grandName" placeholder="اسم الجد">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg> اسم العائلة @if($req['familyName'])<span class="req">*</span>@endif</label>
                        <input type="text" name="familyName" placeholder="اسم العائلة" autocomplete="family-name">
                        <span class="err-msg">مطلوب</span>
                    </div>

                    <div class="field photo-field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg> الصورة الشخصية (6×4) @if($req['photo'])<span class="req">*</span>@endif</label>
                        <label class="photo-upload" id="photoUploadLbl">
                            <input type="file" accept="image/*" id="photoInput">
                            <span class="photo-hint"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3.2"/></svg> اضغط لإرفاق صورة</span>
                            <span class="photo-name" id="photoName"></span>
                            <button type="button" class="photo-remove" id="photoRemove" title="إزالة الصورة">✕</button>
                        </label>

                        <label class="id-photo-label"><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="10" r="2"/><path d="M13 9h5M13 13h5M5 16h9"/></svg> صورة الهوية @if($req['idPhoto'])<span class="req">*</span>@endif</label>
                        <label class="photo-upload id-photo-upload" id="idPhotoUploadLbl">
                            <input type="file" accept="image/*" id="idPhotoInput">
                            <span class="photo-hint"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3.2"/></svg> اضغط لإرفاق صورة الهوية</span>
                            <span class="photo-name" id="idPhotoName"></span>
                            <button type="button" class="photo-remove" id="idPhotoRemove" title="إزالة صورة الهوية">✕</button>
                        </label>
                        <span class="hint" style="display:flex;align-items:center;gap:6px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg> لن تظهر داخل النموذج — تُستخدم من قِبل الإدارة فقط.</span>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M14 9h4M14 13h4M5 16h10"/></svg> رقم الهوية @if($req['idNumber'])<span class="req">*</span>@endif</label>
                        <input type="text" name="idNumber" inputmode="numeric" maxlength="10" placeholder="10 أرقام">
                        <span class="err-msg">أدخل رقم هوية صحيح (10 أرقام)</span>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18v10H3z"/><path d="M3 11h18"/></svg> نوع الهوية @if($req['idType'])<span class="req">*</span>@endif</label>
                        <div class="seg">
                            <label><input type="radio" name="idType" value="هوية وطنية" checked><span class="seg-in">هوية وطنية</span></label>
                            <label><input type="radio" name="idType" value="إقامة"><span class="seg-in">إقامة</span></label>
                        </div>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg> تاريخ انتهاء الهوية (هجري) @if($req['idExpiry'])<span class="req">*</span>@endif</label>
                        <div class="hijri-picker" data-name="idExpiry" data-years="exp">
                            <select class="hp-day" aria-label="اليوم"></select>
                            <select class="hp-month" aria-label="الشهر"></select>
                            <select class="hp-year" aria-label="السنة"></select>
                        </div>
                        <span class="err-msg">مطلوب</span>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg> الجنسية @if($req['nationality'])<span class="req">*</span>@endif</label>
                        <input type="text" name="nationality" placeholder="مثال: سعودي" value="سعودي">
                        <span class="err-msg">هذا الحقل مطلوب</span>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="14" r="5"/><path d="M14 10l5-5M15 5h4v4"/></svg> الجنس @if($req['gender'])<span class="req">*</span>@endif</label>
                        <div class="seg">
                            <label><input type="radio" name="gender" value="ذكر" checked><span class="seg-in">ذكر</span></label>
                            <label><input type="radio" name="gender" value="أنثى"><span class="seg-in">أنثى</span></label>
                        </div>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5-7-11a7 7 0 0114 0c0 6-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg> مكان الميلاد @if($req['birthPlace'])<span class="req">*</span>@endif</label>
                        <input type="text" name="birthPlace" placeholder="المدينة / الدولة">
                        <span class="err-msg">مطلوب</span>
                    </div>

                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg> تاريخ الميلاد (هجري) @if($req['birthDate'])<span class="req">*</span>@endif</label>
                        <div class="hijri-picker" data-name="birthDate" data-years="birth">
                            <select class="hp-day" aria-label="اليوم"></select>
                            <select class="hp-month" aria-label="الشهر"></select>
                            <select class="hp-year" aria-label="السنة"></select>
                        </div>
                        <span class="err-msg">مطلوب</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== المؤهلات العلمية ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 3 3 6 3s6-2 6-3v-5"/></svg></span>
                <h3>المؤهلات العلمية</h3><span class="num">2</span>
            </div>
            <div class="card-body">
                <div class="grid">
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 3 3 6 3s6-2 6-3v-5"/></svg> المؤهل العلمي @if($req['qualification'])<span class="req">*</span>@endif</label>
                        <input type="text" name="qualification" placeholder="مثال: بكالوريوس">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V5a2 2 0 012-2h12v18H6a2 2 0 01-2-2z"/><path d="M8 7h8M8 11h8"/></svg> التخصص @if($req['major'])<span class="req">*</span>@endif</label>
                        <input type="text" name="major" placeholder="مثال: الشريعة / إدارة">
                        <span class="err-msg">مطلوب</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== بيانات العمل ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg></span>
                <h3>بيانات العمل</h3><span class="num">3</span>
            </div>
            <div class="card-body">
                <div class="grid">
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg> مكان العمل (المجمع) @if($req['workplace'])<span class="req">*</span>@endif</label>
                        <input type="text" name="workplace" placeholder="اسم المجمع">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg> المسمى الوظيفي في المجمع @if($req['jobTitle'])<span class="req">*</span>@endif</label>
                        <input type="text" name="jobTitle" placeholder="المسمى الوظيفي">
                        <span class="err-msg">مطلوب</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== بيانات التواصل ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 01-2.2 2 19 19 0 01-8.3-3 18.7 18.7 0 01-5.7-5.7 19 19 0 01-3-8.4A2 2 0 014.8 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.4 2.1L9 9.7a16 16 0 005.3 5.3l1.1-1.1a2 2 0 012.1-.5c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg></span>
                <h3>بيانات التواصل</h3><span class="num">4</span>
            </div>
            <div class="card-body">
                <div class="grid">
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5h6l2 5-3 2a14 14 0 006 6l2-3 5 2v6a2 2 0 01-2 2A18 18 0 013 7a2 2 0 010-2z"/></svg> رقم الهاتف @if($req['phone'])<span class="req">*</span>@endif</label>
                        <input type="tel" name="phone" inputmode="tel" placeholder="هاتف ثابت">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg> رقم الجوال @if($req['mobile'])<span class="req">*</span>@endif</label>
                        <input type="tel" name="mobile" inputmode="tel" maxlength="10" placeholder="05XXXXXXXX">
                        <span class="err-msg">أدخل رقم جوال صحيح يبدأ بـ 05</span>
                    </div>
                    <div class="field col-2">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg> البريد الإلكتروني الشخصي @if($req['email'])<span class="req">*</span>@endif</label>
                        <input type="email" name="email" placeholder="name@example.com" autocomplete="email">
                        <span class="err-msg">أدخل بريداً إلكترونياً صحيحاً</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4l16 16M20 4L9 15M4 20l7-7"/></svg> تويتر / X @if($req['twitter'])<span class="req">*</span>@endif</label>
                        <input type="text" name="twitter" placeholder="@username">
                        <span class="err-msg">مطلوب</span>
                    </div>
                    <div class="field">
                        <label><svg class="li" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9h3V5h-3a4 4 0 00-4 4v2H7v4h3v6h4v-6h3l1-4h-4V9a1 1 0 011-1z"/></svg> فيسبوك @if($req['facebook'])<span class="req">*</span>@endif</label>
                        <input type="text" name="facebook" placeholder="رابط الحساب">
                        <span class="err-msg">مطلوب</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== بيانات العنوان ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5-7-11a7 7 0 0114 0c0 6-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                <h3>بيانات العنوان</h3><span class="num">5</span>
            </div>
            <div class="card-body">
                <div class="grid">
                    <div class="field"><label>المنطقة @if($req['region'])<span class="req">*</span>@endif</label><input type="text" name="region" placeholder="المنطقة"><span class="err-msg">مطلوب</span></div>
                    <div class="field"><label>المدينة @if($req['city'])<span class="req">*</span>@endif</label><input type="text" name="city" placeholder="المدينة"><span class="err-msg">مطلوب</span></div>
                    <div class="field"><label>الحي @if($req['district'])<span class="req">*</span>@endif</label><input type="text" name="district" placeholder="الحي"><span class="err-msg">مطلوب</span></div>
                    <div class="field"><label>الشارع @if($req['street'])<span class="req">*</span>@endif</label><input type="text" name="street" placeholder="الشارع"><span class="err-msg">مطلوب</span></div>
                    <div class="field"><label>رقم المبنى @if($req['buildingNo'])<span class="req">*</span>@endif</label><input type="text" name="buildingNo" inputmode="numeric" placeholder="رقم المبنى"><span class="err-msg">مطلوب</span></div>
                    <div class="field"><label>رقم الشقة @if($req['aptNo'])<span class="req">*</span>@endif</label><input type="text" name="aptNo" inputmode="numeric" placeholder="رقم الشقة"><span class="err-msg">مطلوب</span></div>
                </div>
            </div>
        </section>

        {{-- ====== التوقيع الإلكتروني ====== --}}
        <section class="card">
            <div class="card-head">
                <span class="ci"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17c3 0 4-8 7-8s2 6 4 6 2-4 4-4"/><path d="M3 21h18"/></svg></span>
                <h3>التوقيع الإلكتروني @if($req['signature'])<span class="req">*</span>@endif</h3><span class="num">6</span>
            </div>
            <div class="card-body">
                <div class="sig-wrap">
                    <p class="t-small" style="margin:0">وقّع باستخدام الماوس أو بإصبعك على الجوال <b style="color:var(--brand-navy)">فوق الخط</b> داخل الإطار التالي:</p>
                    <div class="sig-canvas-box" id="sigBox">
                        <canvas id="sigCanvas"></canvas>
                        <span class="sig-line-tag">✗</span>
                        <div class="sig-placeholder" id="sigPlaceholder">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="var(--fg-3)" stroke-width="1.6" stroke-linecap="round"><path d="M3 17c3 0 4-8 7-8s2 6 4 6 2-4 4-4"/></svg>
                            وقّع فوق الخط
                        </div>
                    </div>
                    <div class="sig-actions">
                        <button type="button" class="btn btn-danger" id="sigClear"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg> مسح التوقيع</button>
                        <button type="button" class="btn btn-navy" id="sigSave"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12l5 5L20 7"/></svg> حفظ التوقيع</button>
                        <span class="sig-status" id="sigStatus"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg> لم يتم حفظ التوقيع بعد</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ====== الأزرار الرئيسية ====== --}}
        <div class="main-actions">
            <button type="button" class="btn btn-ghost" id="viewOriginalBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                عرض النموذج
            </button>
            <button type="button" class="btn btn-ghost" id="loadBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12a9 9 0 11-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>
                استرجاع مسودّتي
            </button>
            <button type="submit" class="btn btn-primary" id="saveBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                حفظ البيانات وتعبئة الاستمارة
            </button>
        </div>
    </form>

    <div class="footer-note">
        <p>© جميع الحقوق محفوظة — الجمعية الخيرية لتحفيظ القرآن الكريم ببريدة.</p>
    </div>
</main>

{{-- ======================= نافذة الاستمارة الرسمية ======================= --}}
<div class="modal-back" id="docModal">
    <div class="modal">
        <div class="modal-head">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--brand-navy)" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
            <h3 id="docModalTitle">النسخة الرسمية المطابقة للأصل</h3>
            <button class="icon-btn" style="background:var(--card-2);color:var(--text)" id="docClose">✕</button>
        </div>
        <div class="modal-body">
            <div class="doc-scroll" id="printArea">
                @include('survey.partials.official-doc')
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" id="docPreview"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> معاينة</button>
            <button class="btn btn-navy" id="docPrint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><path d="M6 14h12v8H6z"/></svg> طباعة</button>
            <button class="btn btn-primary" id="docPdf"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg> تحميل PDF</button>
        </div>
    </div>
</div>

{{-- ======================= معاينة النموذج قبل الحفظ ======================= --}}
<div class="modal-back" id="originalModal">
    <div class="modal">
        <div class="modal-head">
            <h3>النموذج (بدون ختم)</h3>
            <button class="icon-btn" style="background:var(--card-2);color:var(--text)" id="originalClose">✕</button>
        </div>
        <div class="modal-body" id="originalBody"></div>
    </div>
</div>
@endsection
