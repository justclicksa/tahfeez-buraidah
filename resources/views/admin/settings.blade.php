@extends('admin.layouts.app')

@section('title', 'إعدادات الموقع')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    @foreach ($groups as $groupKey => $groupLabel)
        @if (isset($settings[$groupKey]))
            <div class="panel">
                <div class="panel-head"><h2>{{ $groupLabel }}</h2></div>
                <div class="panel-body">
                    <div class="form-grid">
                        @foreach ($settings[$groupKey] as $setting)
                            <div class="form-group {{ in_array($setting->type, ['textarea','image']) ? 'full' : '' }}">
                                <label>{{ $setting->label ?: $setting->key }}</label>
                                @switch($setting->type)
                                    @case('textarea')
                                        <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                                        @break
                                    @case('image')
                                        <input type="file" name="settings[{{ $setting->key }}]" class="form-control" accept="image/*" data-preview="prev_{{ $setting->key }}">
                                        <div class="img-preview" id="prev_{{ $setting->key }}">
                                            @if ($setting->value)<img src="{{ asset($setting->value) }}" alt="">@endif
                                        </div>
                                        @break
                                    @case('color')
                                        <div style="display:flex;align-items:center;gap:10px">
                                            <input type="color" value="{{ $setting->value ?: '#007497' }}" class="form-control"
                                                   style="width:56px;height:44px;padding:4px;cursor:pointer;flex:0 0 auto"
                                                   oninput="this.nextElementSibling.value=this.value">
                                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value ?: '#007497' }}"
                                                   class="form-control" style="max-width:150px" dir="ltr"
                                                   oninput="if(/^#[0-9a-fA-F]{6}$/.test(this.value)) this.previousElementSibling.value=this.value">
                                        </div>
                                        @break
                                    @case('select')
                                        <select name="settings[{{ $setting->key }}]" class="form-control">
                                            @foreach (($fontOptions ?? []) as $val => $label)
                                                <option value="{{ $val }}" @selected($setting->value === $val)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @break
                                    @default
                                        <input type="{{ $setting->type === 'url' ? 'url' : 'text' }}" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}">
                                @endswitch
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <div class="form-actions">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ الإعدادات</button>
    </div>
</form>
@endsection
