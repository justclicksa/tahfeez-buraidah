@extends('admin.layouts.app')

@section('title', $item->exists ? 'تعديل صفحة' : 'إضافة صفحة')

@section('content')
<div class="panel">
    <div class="panel-head"><h2>{{ $item->exists ? 'تعديل صفحة' : 'إضافة صفحة جديدة' }}</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ $item->exists ? route('admin.pages.update', $item) : route('admin.pages.store') }}" enctype="multipart/form-data">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="title">عنوان الصفحة <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
                </div>
                <div class="form-group">
                    <label for="slug">الرابط (اختياري)</label>
                    <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $item->slug) }}" placeholder="يُنشأ تلقائياً من العنوان">
                    <span class="form-hint">سيكون الرابط: /p/&lt;الرابط&gt;</span>
                </div>

                <div class="form-group full">
                    <label for="content">المحتوى الرئيسي (محرر نصي غني)</label>
                    <textarea id="content" name="content" rows="12">{{ old('content', $item->content) }}</textarea>
                </div>
            </div>

            {{-- محرّر البلوكات --}}
            <div x-data="pageBlocks()" x-init="init()" style="margin-top:22px;">
                <div class="panel-head" style="padding:0 0 10px;">
                    <h2 style="font-size:15px;"><i class="fa-solid fa-layer-group"></i> بلوكات إضافية (قابلة للترتيب)</h2>
                </div>

                <div class="block-toolbar">
                    <button type="button" class="btn btn-light btn-sm" @click="add('heading')"><i class="fa-solid fa-heading"></i> عنوان</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('text')"><i class="fa-solid fa-align-right"></i> نص</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('image')"><i class="fa-solid fa-image"></i> صورة</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('video')"><i class="fa-solid fa-video"></i> فيديو</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('pdf')"><i class="fa-solid fa-file-pdf"></i> ملف PDF</button>
                    <button type="button" class="btn btn-light btn-sm" @click="add('cards')"><i class="fa-solid fa-table-cells-large"></i> بطاقات</button>
                </div>

                <template x-for="(block, idx) in blocks" :key="block.uid">
                    <div class="block-row">
                        <div class="block-row-head">
                            <span class="block-type" x-text="typeLabel(block.type)"></span>
                            <div class="spacer"></div>
                            <button type="button" class="btn btn-light btn-icon btn-sm" @click="move(idx,-1)" :disabled="idx===0"><i class="fa-solid fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-light btn-icon btn-sm" @click="move(idx,1)" :disabled="idx===blocks.length-1"><i class="fa-solid fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-danger btn-icon btn-sm" @click="remove(idx)"><i class="fa-solid fa-xmark"></i></button>
                        </div>

                        {{-- عنوان --}}
                        <template x-if="block.type==='heading'">
                            <input type="text" class="form-control" placeholder="نص العنوان" x-model="block.text">
                        </template>

                        {{-- نص --}}
                        <template x-if="block.type==='text'">
                            <textarea class="form-control" rows="4" placeholder="النص (يدعم HTML بسيط)" x-model="block.html"></textarea>
                        </template>

                        {{-- صورة --}}
                        <template x-if="block.type==='image'">
                            <div>
                                <template x-if="block.src">
                                    <img :src="assetBase + '/' + block.src" style="max-height:120px;border-radius:8px;margin-bottom:8px;display:block;">
                                </template>
                                <input type="file" class="form-control" accept="image/*" :name="'upload[' + block.uid + ']'">
                                <input type="text" class="form-control" style="margin-top:8px;" placeholder="تعليق أسفل الصورة (اختياري)" x-model="block.caption">
                            </div>
                        </template>

                        {{-- فيديو --}}
                        <template x-if="block.type==='video'">
                            <input type="text" class="form-control" placeholder="رابط يوتيوب (embed أو عادي)" x-model="block.url">
                        </template>

                        {{-- PDF --}}
                        <template x-if="block.type==='pdf'">
                            <div>
                                <template x-if="block.src">
                                    <a :href="assetBase + '/' + block.src" target="_blank" class="form-hint"><i class="fa-solid fa-paperclip"></i> الملف الحالي</a>
                                </template>
                                <input type="text" class="form-control" placeholder="عنوان الملف" x-model="block.title">
                                <input type="file" class="form-control" style="margin-top:8px;" accept="application/pdf" :name="'upload[' + block.uid + ']'">
                            </div>
                        </template>

                        {{-- بطاقات --}}
                        <template x-if="block.type==='cards'">
                            <div>
                                <template x-for="(card, ci) in block.items" :key="ci">
                                    <div class="repeater-row">
                                        <input type="text" class="form-control" placeholder="عنوان البطاقة" x-model="card.title">
                                        <input type="text" class="form-control" placeholder="نص البطاقة" x-model="card.text">
                                        <button type="button" class="btn btn-danger btn-icon btn-sm" @click="block.items.splice(ci,1)"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </template>
                                <button type="button" class="btn btn-light btn-sm" @click="block.items.push({title:'',text:''})"><i class="fa-solid fa-plus"></i> إضافة بطاقة</button>
                            </div>
                        </template>
                    </div>
                </template>

                <input type="hidden" name="blocks_json" :value="JSON.stringify(blocks)">
            </div>

            <div class="form-grid" style="margin-top:18px;">
                <div class="form-group">
                    <label for="sort_order">الترتيب</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:12px;cursor:pointer;">
                        <span class="switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </span>
                        <span>مفعّلة</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ الصفحة</button>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-light">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        directionality: 'rtl',
        height: 380,
        menubar: false,
        plugins: 'lists link image table code autolink',
        toolbar: 'undo redo | blocks | bold italic | bullist numlist | alignright aligncenter alignleft | link image table | code',
        branding: false,
    });

    var assetBase = "{{ rtrim(url('/'), '/') }}";

    function pageBlocks() {
        return {
            assetBase: assetBase,
            blocks: @json($item->blocks ?? [], JSON_UNESCAPED_UNICODE),
            init() {
                if (!Array.isArray(this.blocks)) this.blocks = [];
                this.blocks.forEach(b => {
                    if (!b.uid) b.uid = this.uid();
                    if (b.type === 'cards' && !Array.isArray(b.items)) b.items = [];
                });
            },
            uid() { return 'b' + Math.random().toString(36).slice(2, 9); },
            typeLabel(t) {
                return ({heading:'عنوان', text:'نص', image:'صورة', video:'فيديو', pdf:'ملف PDF', cards:'بطاقات'})[t] || t;
            },
            add(type) {
                var block = { uid: this.uid(), type: type };
                if (type === 'cards') block.items = [{title:'',text:''}];
                this.blocks.push(block);
            },
            remove(i) { this.blocks.splice(i, 1); },
            move(i, dir) {
                var j = i + dir;
                if (j < 0 || j >= this.blocks.length) return;
                var tmp = this.blocks[i];
                this.blocks[i] = this.blocks[j];
                this.blocks[j] = tmp;
            },
        };
    }
</script>
@endsection
