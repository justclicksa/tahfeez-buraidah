@extends('admin.layouts.app')

@section('title', 'إضافة مستخدم')

@section('content')
<div class="crumb"><a href="{{ route('admin.users.index') }}">المستخدمون</a> / إضافة</div>
<div class="panel">
    <div class="panel-head"><h2>إضافة مستخدم</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form')
        </form>
    </div>
</div>
@endsection
