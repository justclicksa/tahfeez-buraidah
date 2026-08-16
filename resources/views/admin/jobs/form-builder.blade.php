@extends('admin.layouts.app')

@section('title', 'مصمم نموذج التقديم')

@section('content')
<style>
    .fb-wrap { display: grid; grid-template-columns: 1fr 380px; gap: 18px; align-items: start; }
    @media (max-width: 1100px) { .fb-wrap { grid-template-columns: 1fr; } }

    .fb-card { background: #fff; border: 1px solid #e3e8ee; border-radius: 12px; padding: 16px; margin-bottom: 12px; transition: box-shadow .15s; }
    .fb-card:hover { box-shadow: 0 3px 12px rgba(0,0,0,.06); }
    .fb-card.inactive { opacity: .55; background: #fafbfc; }
    .fb-card-head { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
    .fb-card-head .fb-type-chip { font-size: 11px; background: #eef4f8; color: var(--primary, #007497); border-radius: 20px; padding: 3px 10px; white-space: nowrap; }
    .fb-core-chip { font-size: 11px; background: #fff4e0; color: #a06000; border-radius: 20px; padding: 3px 10px; white-space: nowrap; }
    .fb-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .fb-grid .full { grid-column: 1 / -1; }
    .fb-opt-row { display: flex; gap: 8px; margin-bottom: 6px; align-items: center; }
    .fb-opt-row .form-control { margin: 0; }
    .fb-mini-label { font-size: 12px; color: #6b7a86; margin: 8px 0 4px; display: block; }
    .fb-toolbar { display: flex; flex-wrap: wrap; gap: 8px; margin: 14px 0; }
    .fb-preview { position: sticky; top: 14px; }
    .fb-preview-form { background: #fff; border: 1px solid #e3e8ee; border-radius: 12px; padding: 18px; max-height: 75vh; overflow-y: auto; }
    .fb-preview-form .pv-field { margin-bottom: 14px; }
    .fb-preview-form .pv-label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 5px; }
    .fb-preview-form .pv-label .req { color: #d33; }
    .fb-preview-form .pv-hint { font-size: 11px; color: #8a97a3; margin-top: 3px; }
    .fb-preview-form .pv-section { font-size: 15px; font-weight: 800; color: var(--primary, #007497); border-bottom: 2px solid #eef4f8; padding-bottom: 6px; margin: 18px 0 12px; }
    .fb-preview-form .pv-general { border: 1px dashed #cfd8e0; border-radius: 10px; padding: 12px; margin-bottom: 14px; background: #fafcfd; }
    .fb-half-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .fb-switchline { display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; white-space: nowrap; }
    .fb-empty { text-align: center; color: #8a97a3; padding: 40px 10px; border: 2px dashed #dde5ec; border-radius: 12px; }
</style>

<div x-data="formBuilder()" x-init="init()">

    {{-- اختيار النموذج: العام أو وظيفة معيّنة --}}
    <div class="panel" style="margin-bottom: 16px;">
        <div class="panel-head">
            <i class="fa-solid fa-wand-magic-sparkles" style="color:var(--primary);font-size:18px;"></i>
            <h2>مصمم نموذج التقديم على الوظائف</h2>
            <div class="spacer"></div>
            <form method="GET" action="{{ route('admin.job-form.index') }}" style="display:flex;gap:8px;align-items:center;">
                <label for="vacancySwitcher" class="form-hint" style="white-space:nowrap;">النموذج المعروض:</label>
                <select id="vacancySwitcher" name="vacancy" class="form-control" style="min-width:220px;" onchange="this.form.submit()">
                    <option value="">النموذج العام (كل الوظائف)</option>
                    @foreach ($vacancies as $v)
                        <option value="{{ $v->id }}" {{ ($vacancy?->id) === $v->id ? 'selected' : '' }}>{{ $v->title }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="panel-body" style="padding-top:0;">
            <span class="form-hint">
                @if ($vacancy)
                    تصمم الآن حقولاً <b>خاصة بوظيفة «{{ $vacancy->title }}»</b> — ستظهر بعد حقول النموذج العام.
                @else
                    تصمم الآن <b>النموذج العام</b> المطبّق على جميع الوظائف. الحقول الأساسية (المميزة بشارة «أساسي») تُعدّل ولا تُحذف لأنها مرتبطة ببيانات الطلب الرئيسية.
                @endif
            </span>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.job-form.save') }}" @submit="serialize">
        @csrf
        <input type="hidden" name="vacancy_id" value="{{ $vacancy?->id }}">
        <input type="hidden" name="fields" x-ref="fieldsJson">

        <div class="fb-wrap">
            {{-- ===== عمود التحرير ===== --}}
            <div>
                {{-- شريط إضافة الحقول --}}
                <div class="fb-toolbar">
                    <button type="button" class="btn btn-primary btn-sm" @click="add('text')"><i class="fa-solid fa-plus"></i> نص قصير</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('textarea')"><i class="fa-solid fa-align-right"></i> نص طويل</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('select')"><i class="fa-solid fa-square-caret-down"></i> قائمة</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('radio')"><i class="fa-regular fa-circle-dot"></i> اختيار واحد</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('checkbox')"><i class="fa-regular fa-square-check"></i> اختيارات متعددة</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('date')"><i class="fa-regular fa-calendar"></i> تاريخ</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('number')"><i class="fa-solid fa-hashtag"></i> رقم</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('file')"><i class="fa-solid fa-paperclip"></i> ملف</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('section')"><i class="fa-solid fa-heading"></i> عنوان قسم</button>
                </div>

                <template x-if="fields.length === 0">
                    <div class="fb-empty">
                        <i class="fa-regular fa-clipboard" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                        لا توجد حقول بعد — أضف أول حقل من الشريط أعلاه.
                    </div>
                </template>

                <template x-for="(f, idx) in fields" :key="f.uid">
                    <div class="fb-card" :class="{ inactive: !f.is_active }">
                        <div class="fb-card-head">
                            <span class="fb-type-chip" x-text="typeLabel(f.type)"></span>
                            <template x-if="f.is_core"><span class="fb-core-chip"><i class="fa-solid fa-lock" style="font-size:9px;"></i> أساسي</span></template>
                            <div class="spacer"></div>
                            <button type="button" class="btn btn-light btn-icon btn-sm" title="أعلى" @click="move(idx,-1)" :disabled="idx===0"><i class="fa-solid fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-light btn-icon btn-sm" title="أسفل" @click="move(idx,1)" :disabled="idx===fields.length-1"><i class="fa-solid fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-light btn-icon btn-sm" title="نسخ الحقل" x-show="!f.is_core" @click="duplicate(idx)"><i class="fa-regular fa-copy"></i></button>
                            <button type="button" class="btn btn-danger btn-icon btn-sm" title="حذف" x-show="!f.is_core" @click="remove(idx)"><i class="fa-solid fa-trash"></i></button>
                        </div>

                        <div class="fb-grid">
                            <div :class="f.type === 'section' ? 'full' : ''">
                                <label class="fb-mini-label">عنوان الحقل</label>
                                <input type="text" class="form-control" x-model="f.label" placeholder="مثال: سنوات الخبرة">
                            </div>

                            <template x-if="f.type !== 'section' && !f.is_core">
                                <div>
                                    <label class="fb-mini-label">نوع الحقل</label>
                                    <select class="form-control" x-model="f.type" @change="onTypeChange(f)">
                                        <template x-for="(lbl, t) in types" :key="t">
                                            <option :value="t" x-text="lbl" :selected="f.type === t"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>

                            <template x-if="!['section','file','radio','checkbox'].includes(f.type)">
                                <div>
                                    <label class="fb-mini-label">النص التوضيحي داخل الحقل (placeholder)</label>
                                    <input type="text" class="form-control" x-model="f.placeholder">
                                </div>
                            </template>

                            <template x-if="f.type !== 'section'">
                                <div>
                                    <label class="fb-mini-label">تلميح يظهر أسفل الحقل (اختياري)</label>
                                    <input type="text" class="form-control" x-model="f.hint">
                                </div>
                            </template>

                            {{-- محرر الخيارات للقوائم والاختيارات --}}
                            <template x-if="['select','radio','checkbox'].includes(f.type)">
                                <div class="full">
                                    <label class="fb-mini-label">الخيارات</label>
                                    <template x-for="(opt, oi) in f.options" :key="oi">
                                        <div class="fb-opt-row">
                                            <i class="fa-regular fa-circle" style="color:#b8c4ce;font-size:11px;"></i>
                                            <input type="text" class="form-control" x-model="opt.label" :placeholder="'الخيار ' + (oi + 1)">
                                            <button type="button" class="btn btn-danger btn-icon btn-sm" @click="f.options.splice(oi,1)" :disabled="f.is_core && f.options.length <= 2"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                    </template>
                                    <button type="button" class="btn btn-light btn-sm" @click="f.options.push({value:'',label:''})"><i class="fa-solid fa-plus"></i> إضافة خيار</button>
                                </div>
                            </template>

                            {{-- قواعد إضافية حسب النوع --}}
                            <template x-if="f.type === 'text' || f.type === 'textarea'">
                                <div class="full fb-half-row">
                                    <div>
                                        <label class="fb-mini-label">أقل عدد أحرف (اختياري)</label>
                                        <input type="number" min="0" class="form-control" x-model.number="f.rules.min_length">
                                    </div>
                                    <div>
                                        <label class="fb-mini-label">أقصى عدد أحرف (اختياري)</label>
                                        <input type="number" min="0" class="form-control" x-model.number="f.rules.max_length">
                                    </div>
                                </div>
                            </template>

                            <template x-if="f.type === 'number'">
                                <div class="full fb-half-row">
                                    <div>
                                        <label class="fb-mini-label">أقل قيمة (اختياري)</label>
                                        <input type="number" class="form-control" x-model.number="f.rules.min">
                                    </div>
                                    <div>
                                        <label class="fb-mini-label">أقصى قيمة (اختياري)</label>
                                        <input type="number" class="form-control" x-model.number="f.rules.max">
                                    </div>
                                </div>
                            </template>

                            <template x-if="f.type === 'file' && !f.is_core">
                                <div class="full fb-half-row">
                                    <div>
                                        <label class="fb-mini-label">الامتدادات المسموحة (مفصولة بفواصل)</label>
                                        <input type="text" class="form-control" x-model="f.rules.accept" placeholder="pdf,doc,docx">
                                    </div>
                                    <div>
                                        <label class="fb-mini-label">أقصى حجم بالكيلوبايت</label>
                                        <input type="number" min="1" class="form-control" x-model.number="f.rules.max_size" placeholder="5120">
                                    </div>
                                </div>
                            </template>
                        </div>

                        <template x-if="f.type !== 'section'">
                            <div style="display:flex;gap:18px;margin-top:12px;flex-wrap:wrap;">
                                <label class="fb-switchline">
                                    <span class="switch"><input type="checkbox" x-model="f.is_required"><span class="slider"></span></span>
                                    إلزامي
                                </label>
                                <label class="fb-switchline">
                                    <span class="switch"><input type="checkbox" x-model="f.is_active"><span class="slider"></span></span>
                                    مفعّل (يظهر في النموذج)
                                </label>
                                <label class="fb-switchline">
                                    عرض الحقل:
                                    <select class="form-control" style="width:auto;padding:4px 26px 4px 8px;" x-model="f.width">
                                        <option value="full">صف كامل</option>
                                        <option value="half">نصف صف</option>
                                    </select>
                                </label>
                            </div>
                        </template>
                    </div>
                </template>

                <div class="form-actions" style="margin-top:16px;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ النموذج</button>
                    <a href="{{ route('admin.resource.index', 'vacancies') }}" class="btn btn-light">الوظائف الشاغرة</a>
                </div>
            </div>

            {{-- ===== المعاينة الحية ===== --}}
            <div class="fb-preview">
                <div class="panel-head" style="padding:0 0 10px;">
                    <h2 style="font-size:15px;"><i class="fa-regular fa-eye"></i> معاينة حية — كما يراها المتقدّم</h2>
                </div>
                <div class="fb-preview-form">
                    @if ($vacancy && $generalFields->count())
                        <div class="pv-general">
                            <span class="form-hint" style="display:block;margin-bottom:8px;"><i class="fa-solid fa-layer-group"></i> حقول النموذج العام (تُعدّل من «النموذج العام»)</span>
                            @foreach ($generalFields as $gf)
                                <div class="pv-field">
                                    <span class="pv-label">{{ $gf->label }} @if($gf->is_required)<span class="req">*</span>@endif</span>
                                    <input type="text" class="form-control" placeholder="{{ $gf->placeholder }}" disabled>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <template x-if="visibleFields().length === 0 && {{ $vacancy ? 'true' : 'false' }} === false">
                        <p class="form-hint" style="text-align:center;">أضف حقولاً لتظهر المعاينة هنا.</p>
                    </template>

                    <template x-for="f in visibleFields()" :key="'pv' + f.uid">
                        <div>
                            <template x-if="f.type === 'section'">
                                <div class="pv-section" x-text="f.label || 'عنوان القسم'"></div>
                            </template>

                            <template x-if="f.type !== 'section'">
                                <div class="pv-field">
                                    <span class="pv-label">
                                        <span x-text="f.label || 'حقل بدون عنوان'"></span>
                                        <template x-if="f.is_required"><span class="req">*</span></template>
                                    </span>

                                    <template x-if="['text','email','phone','national_id'].includes(f.type)">
                                        <input type="text" class="form-control" :placeholder="f.placeholder" disabled>
                                    </template>
                                    <template x-if="f.type === 'number'">
                                        <input type="number" class="form-control" :placeholder="f.placeholder" disabled>
                                    </template>
                                    <template x-if="f.type === 'date'">
                                        <input type="date" class="form-control" disabled>
                                    </template>
                                    <template x-if="f.type === 'textarea'">
                                        <textarea class="form-control" rows="3" :placeholder="f.placeholder" disabled></textarea>
                                    </template>
                                    <template x-if="f.type === 'select'">
                                        <select class="form-control" disabled>
                                            <option>— اختر —</option>
                                            <template x-for="opt in f.options"><option x-text="opt.label"></option></template>
                                        </select>
                                    </template>
                                    <template x-if="f.type === 'radio'">
                                        <div>
                                            <template x-for="(opt, oi) in f.options" :key="oi">
                                                <label style="display:block;font-size:13px;margin:3px 0;"><input type="radio" disabled> <span x-text="opt.label || ('الخيار ' + (oi+1))"></span></label>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="f.type === 'checkbox'">
                                        <div>
                                            <template x-for="(opt, oi) in f.options" :key="oi">
                                                <label style="display:block;font-size:13px;margin:3px 0;"><input type="checkbox" disabled> <span x-text="opt.label || ('الخيار ' + (oi+1))"></span></label>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="f.type === 'file'">
                                        <input type="file" class="form-control" disabled>
                                    </template>

                                    <template x-if="f.hint">
                                        <span class="pv-hint" x-text="f.hint"></span>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function formBuilder() {
        return {
            types: @json(\App\Models\JobFormField::TYPES, JSON_UNESCAPED_UNICODE),
            fields: @json($builderFields, JSON_UNESCAPED_UNICODE),

            init() {
                // ضمان أن rules كائن قابل للربط دائماً
                this.fields.forEach(f => { if (!f.rules || Array.isArray(f.rules)) f.rules = {}; });
            },

            uid() { return 'n' + Math.random().toString(36).slice(2, 9); },

            typeLabel(t) { return this.types[t] || t; },

            add(type) {
                const f = {
                    id: null, uid: this.uid(), label: '', type: type,
                    placeholder: '', hint: '', options: [],
                    is_required: false, is_active: true, is_core: false,
                    width: 'full', rules: {},
                };
                if (['select', 'radio', 'checkbox'].includes(type)) {
                    f.options = [{ value: '', label: '' }, { value: '', label: '' }];
                }
                this.fields.push(f);
                this.$nextTick(() => {
                    const cards = document.querySelectorAll('.fb-card');
                    cards[cards.length - 1]?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            },

            onTypeChange(f) {
                if (['select', 'radio', 'checkbox'].includes(f.type) && (!f.options || f.options.length === 0)) {
                    f.options = [{ value: '', label: '' }, { value: '', label: '' }];
                }
            },

            duplicate(idx) {
                const src = this.fields[idx];
                const copy = JSON.parse(JSON.stringify(src));
                copy.id = null;
                copy.uid = this.uid();
                copy.is_core = false;
                copy.label = (copy.label || '') + ' (نسخة)';
                this.fields.splice(idx + 1, 0, copy);
            },

            remove(idx) {
                if (this.fields[idx].is_core) return;
                if (confirm('حذف هذا الحقل؟ ستُفقد إعداداته.')) this.fields.splice(idx, 1);
            },

            move(i, dir) {
                const j = i + dir;
                if (j < 0 || j >= this.fields.length) return;
                const tmp = this.fields[i];
                this.fields[i] = this.fields[j];
                this.fields[j] = tmp;
            },

            visibleFields() { return this.fields.filter(f => f.is_active); },

            serialize() {
                this.$refs.fieldsJson.value = JSON.stringify(this.fields);
            },
        };
    }
</script>
@endsection
