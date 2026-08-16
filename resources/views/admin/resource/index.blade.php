@extends('admin.layouts.app')

@section('title', $config['plural'])

@section('content')
<div class="panel">
    <div class="panel-head">
        <i class="{{ $config['icon'] }}" style="color:var(--primary);font-size:18px;"></i>
        <h2>{{ $config['plural'] }}</h2>
        <span class="form-hint">({{ $items->total() }})</span>
        <div class="spacer"></div>
        @if ($config['creatable'])
            <a href="{{ route('admin.resource.create', $resource) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> إضافة {{ $config['singular'] }}
            </a>
        @endif
    </div>

    @if ($items->count() === 0)
        <div class="empty-state">
            <div><i class="fa-regular fa-folder-open"></i></div>
            لا توجد بيانات بعد.
        </div>
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        @foreach ($config['columns'] as $col)
                            <th>{{ $col['label'] }}</th>
                        @endforeach
                        <th style="width:120px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            @foreach ($config['columns'] as $col)
                                <td>
                                    @php $val = $item->{$col['key']}; @endphp
                                    @switch($col['type'])
                                        @case('image')
                                            @if ($val)
                                                <img class="thumb" src="{{ asset($val) }}" alt="">
                                            @else
                                                <span class="form-hint">—</span>
                                            @endif
                                            @break
                                        @case('bool')
                                            <span class="badge {{ $val ? 'badge-on' : 'badge-off' }}">{{ $val ? 'نعم' : 'لا' }}</span>
                                            @break
                                        @case('status')
                                            @php $map = ['new'=>'badge-new','in_progress'=>'badge-progress','closed'=>'badge-closed']; @endphp
                                            <span class="badge {{ $map[$val] ?? 'badge-off' }}">{{ $item->status_label ?? $val }}</span>
                                            @break
                                        @case('date')
                                            <span class="form-hint">{{ $val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d') : '—' }}</span>
                                            @break
                                        @case('map')
                                            {{ $col['map'][$val] ?? $val }}
                                            @break
                                        @default
                                            {{ \Illuminate\Support\Str::limit($val, 60) ?: '—' }}
                                    @endswitch
                                </td>
                            @endforeach
                            <td>
                                <div class="row-actions">
                                    @if ($resource === 'photo-albums')
                                        <a href="{{ route('admin.album-photos.index', $item->id) }}" class="btn btn-primary btn-icon btn-sm" title="إدارة صور الموضوع">
                                            <i class="fa-solid fa-images"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.resource.edit', [$resource, $item->id]) }}" class="btn btn-light btn-icon btn-sm" title="تعديل">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    @if ($config['deletable'])
                                        <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}"
                                              data-confirm="هل أنت متأكد من الحذف؟">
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
        <div>{{ $items->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
