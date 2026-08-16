@extends('admin.layouts.app')

@section('title', 'تعديل ' . $config['singular'])

@section('content')
<div class="crumb">
    <a href="{{ route('admin.resource.index', $resource) }}">{{ $config['plural'] }}</a> / تعديل {{ $config['singular'] }}
</div>

<div class="panel">
    <div class="panel-head"><h2>تعديل {{ $config['singular'] }}</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('admin.resource.update', [$resource, $item->id]) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.resource._form')
        </form>
    </div>
</div>
@endsection
