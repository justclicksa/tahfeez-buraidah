@extends('admin.layouts.app')

@section('title', $item->exists ? 'تعديل تبويب' : 'إضافة تبويب')

@section('content')
<div class="panel">
    <div class="panel-head"><h2>{{ $item->exists ? 'تعديل تبويب' : 'إضافة تبويب جديد' }}</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ $item->exists ? route('admin.menu.update', $item) : route('admin.menu.store') }}">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group full">
                    <label for="title">العنوان <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
                </div>

                <div class="form-group">
                    <label for="parent_id">القائمة الأب (اختياري)</label>
                    <select id="parent_id" name="parent_id" class="form-control">
                        <option value="">— عنصر رئيسي —</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ (string) old('parent_id', $item->parent_id) === (string) $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                        @endforeach
                    </select>
                    <span class="form-hint">اترك العنصر رئيسياً، أو اجعله ضمن قائمة منسدلة.</span>
                </div>

                <div class="form-group">
                    <label for="type">نوع الوجهة</label>
                    <select id="type" name="type" class="form-control" onchange="toggleMenuType()">
                        <option value="route" {{ old('type', $item->type) === 'route' ? 'selected' : '' }}>صفحة جاهزة من الموقع</option>
                        <option value="page" {{ old('type', $item->type) === 'page' ? 'selected' : '' }}>صفحة مخصّصة (منشئ الصفحات)</option>
                        <option value="url" {{ old('type', $item->type) === 'url' ? 'selected' : '' }}>رابط خارجي</option>
                    </select>
                    <span class="form-hint">اترك الوجهة فارغة إذا كان هذا العنصر عنوان قائمة منسدلة فقط.</span>
                </div>

                <div class="form-group full" data-type="route">
                    <label for="value_route">الصفحة الجاهزة</label>
                    <select id="value_route" class="form-control" onchange="syncValue('route')">
                        <option value="">— بدون (عنوان قائمة منسدلة) —</option>
                        @foreach($routes as $rk => $rl)
                            <option value="{{ $rk }}" {{ old('value', $item->value) === $rk ? 'selected' : '' }}>{{ $rl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full" data-type="page">
                    <label for="value_page">الصفحة المخصّصة</label>
                    <select id="value_page" class="form-control" onchange="syncValue('page')">
                        <option value="">— اختر صفحة —</option>
                        @foreach($pages as $pg)
                            <option value="{{ $pg->slug }}" {{ old('value', $item->value) === $pg->slug ? 'selected' : '' }}>{{ $pg->title }}</option>
                        @endforeach
                    </select>
                    @if($pages->isEmpty())<span class="form-hint">لا توجد صفحات مخصّصة بعد — أنشئها من "الصفحات".</span>@endif
                </div>

                <div class="form-group full" data-type="url">
                    <label for="value_url">الرابط الخارجي</label>
                    <input type="text" id="value_url" class="form-control" placeholder="https://..." value="{{ old('type', $item->type) === 'url' ? old('value', $item->value) : '' }}" onchange="syncValue('url')" oninput="syncValue('url')">
                </div>

                <input type="hidden" name="value" id="value" value="{{ old('value', $item->value) }}">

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
                        <span>مفعّل (يظهر في القائمة)</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-light">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleMenuType() {
        var type = document.getElementById('type').value;
        document.querySelectorAll('[data-type]').forEach(function (el) {
            el.style.display = (el.getAttribute('data-type') === type) ? '' : 'none';
        });
        syncValue(type);
    }
    function syncValue(type) {
        var map = { route: 'value_route', page: 'value_page', url: 'value_url' };
        var src = document.getElementById(map[type]);
        if (src && document.getElementById('type').value === type) {
            document.getElementById('value').value = src.value;
        }
    }
    document.addEventListener('DOMContentLoaded', toggleMenuType);
</script>
@endsection
