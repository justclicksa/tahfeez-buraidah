@extends('admin.layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="crumb"><a href="{{ route('admin.users.index') }}">المستخدمون</a> / تعديل</div>
<div class="panel">
    <div class="panel-head"><h2>تعديل المستخدم</h2></div>
    <div class="panel-body">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
</div>
@endsection
