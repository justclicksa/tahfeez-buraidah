@extends('admin.layouts.app')

@section('title', 'إضافة ' . $config['singular'])

@section('content')
<div class="crumb">
    <a href="{{ route('admin.resource.index', $resource) }}">{{ $config['plural'] }}</a> / إضافة {{ $config['singular'] }}
</div>

<div class="panel">
    <div class="panel-head"><h2>إضافة {{ $config['singular'] }}</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('admin.resource.store', $resource) }}" enctype="multipart/form-data">
            @csrf
            @include('admin.resource._form')
        </form>
    </div>
</div>
@endsection
