@php
    /** يعرض حقول النموذج اعتماداً على إعدادات الوحدة */
@endphp
<div class="form-grid">
    @foreach ($config['fields'] as $field)
        @php
            $name = $field['name'];
            $type = $field['type'] ?? 'text';
            $full = ($field['full'] ?? false) || in_array($type, ['textarea', 'repeater']);
            $current = old($name, $item->{$name} ?? ($field['default'] ?? null));
        @endphp

        <div class="form-group {{ $full ? 'full' : '' }}">
            @if ($type !== 'boolean')
                <label for="f_{{ $name }}">
                    {{ $field['label'] }}
                    @if (str_contains($field['rules'] ?? '', 'required'))<span class="req">*</span>@endif
                </label>
            @endif

            @switch($type)
                @case('textarea')
                    <textarea id="f_{{ $name }}" name="{{ $name }}" class="form-control" rows="4">{{ $current }}</textarea>
                    @break

                @case('select')
                    <select id="f_{{ $name }}" name="{{ $name }}" class="form-control">
                        @foreach ($field['options'] as $val => $lbl)
                            <option value="{{ $val }}" {{ (string) $current === (string) $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    @break

                @case('boolean')
                    <label style="display:flex;align-items:center;gap:12px;cursor:pointer;">
                        <span class="switch">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" id="f_{{ $name }}" name="{{ $name }}" value="1" {{ $current ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </span>
                        <span>{{ $field['label'] }}</span>
                    </label>
                    @break

                @case('image')
                    <input type="file" id="f_{{ $name }}" name="{{ $name }}" class="form-control" accept="image/*" data-preview="prev_{{ $name }}">
                    <div class="img-preview" id="prev_{{ $name }}">
                        @if ($item->{$name})<img src="{{ asset($item->{$name}) }}" alt="">@endif
                    </div>
                    @break

                @case('file')
                    <input type="file" id="f_{{ $name }}" name="{{ $name }}" class="form-control" data-preview="prev_{{ $name }}" @if (! empty($field['accept'])) accept="{{ $field['accept'] }}" @endif>
                    <div id="prev_{{ $name }}">
                        @if ($item->{$name})
                            <a href="{{ asset($item->{$name}) }}" target="_blank" class="form-hint">
                                <i class="fa-solid fa-paperclip"></i> الملف الحالي
                            </a>
                        @endif
                    </div>
                    @break

                @case('static')
                    <div class="form-control" style="background:#f8fafb;min-height:42px;white-space:pre-wrap;">{{ $item->{$name} ?: '—' }}</div>
                    @break

                @case('share-link')
                    @php
                        // الرابط العام للسجل — يُحسب من إعداد الوحدة (share_url)
                        $shareUrl = ($item->exists && isset($config['share_url'])) ? ($config['share_url'])($item) : null;
                    @endphp
                    @if ($shareUrl)
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" class="form-control" value="{{ $shareUrl }}" readonly dir="ltr"
                                   style="background:#f8fafb;" onfocus="this.select();" id="share_{{ $name }}">
                            <button type="button" class="btn btn-light btn-icon" title="نسخ الرابط"
                                    onclick="copyText(document.getElementById('share_{{ $name }}').value, this)">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                            <a href="{{ $shareUrl }}" target="_blank" class="btn btn-light btn-icon" title="فتح الرابط">
                                <i class="fa-solid fa-up-right-from-square"></i>
                            </a>
                        </div>
                    @else
                        <div class="form-control" style="background:#f8fafb;color:#8a97a3;">
                            يظهر الرابط بعد حفظ السجل لأول مرة.
                        </div>
                    @endif
                    @break

                @case('color')
                    <input type="color" id="f_{{ $name }}" name="{{ $name }}" class="form-control"
                           style="height:42px;padding:4px;max-width:120px;"
                           value="{{ $current ?: ($field['default'] ?? '#007497') }}">
                    @break

                @case('repeater')
                    @php $rows = old($name, $item->{$name} ?? []); @endphp
                    <div id="repeater-{{ $name }}">
                        @forelse ($rows as $i => $row)
                            <div class="repeater-row">
                                @foreach ($field['subfields'] as $sf)
                                    <input type="text" name="{{ $name }}[{{ $i }}][{{ $sf['name'] }}]" class="form-control"
                                           placeholder="{{ $sf['label'] }}" value="{{ $row[$sf['name']] ?? '' }}">
                                @endforeach
                                <button type="button" class="btn btn-danger btn-icon btn-sm" onclick="repeaterRemove(this)"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @empty
                        @endforelse
                    </div>
                    <template id="repeater-tpl-{{ $name }}">
                        @foreach ($field['subfields'] as $sf)
                            <input type="text" name="{{ $name }}[__INDEX__][{{ $sf['name'] }}]" class="form-control" placeholder="{{ $sf['label'] }}" value="">
                        @endforeach
                        <button type="button" class="btn btn-danger btn-icon btn-sm" onclick="repeaterRemove(this)"><i class="fa-solid fa-xmark"></i></button>
                    </template>
                    <div><button type="button" class="btn btn-light btn-sm" onclick="repeaterAdd('{{ $name }}')"><i class="fa-solid fa-plus"></i> إضافة صف</button></div>
                    @break

                @default
                    <input type="{{ $type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text') }}"
                           id="f_{{ $name }}" name="{{ $name }}" class="form-control"
                           value="{{ $type === 'date' && $current ? \Illuminate\Support\Carbon::parse($current)->format('Y-m-d') : $current }}">
            @endswitch

            @if (! empty($field['hint']))
                <span class="form-hint">{{ $field['hint'] }}</span>
            @endif
        </div>
    @endforeach
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ</button>
    <a href="{{ route('admin.resource.index', $resource) }}" class="btn btn-light">إلغاء</a>
</div>
