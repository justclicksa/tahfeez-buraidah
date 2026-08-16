@extends('admin.layouts.app')

@section('title', 'المستخدمون')

@section('content')
<div class="panel">
    <div class="panel-head">
        <i class="fa-solid fa-user-shield" style="color:var(--primary);"></i>
        <h2>المستخدمون</h2>
        <div class="spacer"></div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> إضافة مستخدم</a>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>الاسم</th><th>البريد</th><th>الصلاحية</th><th>الحالة</th><th style="width:120px;">الإجراءات</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->role === 'admin' ? 'badge-new' : 'badge-off' }}">{{ $user->role === 'admin' ? 'مدير' : 'محرر' }}</span></td>
                        <td><span class="badge {{ $user->is_active ? 'badge-on' : 'badge-off' }}">{{ $user->is_active ? 'مفعّل' : 'معطّل' }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-light btn-icon btn-sm"><i class="fa-solid fa-pen"></i></a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="حذف المستخدم؟">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-icon btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
