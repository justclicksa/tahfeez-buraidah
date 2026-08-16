<div class="form-grid">
    <div class="form-group">
        <label>الاسم <span class="req">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
    </div>
    <div class="form-group">
        <label>البريد الإلكتروني <span class="req">*</span></label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
    </div>
    <div class="form-group">
        <label>كلمة المرور @if (! $user->exists)<span class="req">*</span>@endif</label>
        <input type="password" name="password" class="form-control" autocomplete="new-password">
        @if ($user->exists)<span class="form-hint">اتركها فارغة لعدم التغيير.</span>@endif
    </div>
    <div class="form-group">
        <label>الصلاحية <span class="req">*</span></label>
        <select name="role" class="form-control">
            <option value="editor" {{ old('role', $user->role) === 'editor' ? 'selected' : '' }}>محرر</option>
            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدير</option>
        </select>
    </div>
    <div class="form-group">
        <label style="display:flex;align-items:center;gap:12px;cursor:pointer;">
            <span class="switch">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->exists ? $user->is_active : true) ? 'checked' : '' }}>
                <span class="slider"></span>
            </span>
            <span>الحساب مفعّل</span>
        </label>
    </div>
</div>

@php $userPerms = old('permissions', $user->permissions ?? []); @endphp
<div class="perm-section">
    <div class="panel-head" style="padding:0 0 6px;">
        <h2 style="font-size:15px;"><i class="fa-solid fa-user-lock"></i> الصلاحيات</h2>
        <span class="form-hint">حدّد ما يمكن لهذا المستخدم فعله في كل وحدة. المدير يملك كل الصلاحيات تلقائياً.</span>
    </div>

    @foreach ($catalog as $groupLabel => $items)
        <div class="perm-group-title">{{ $groupLabel }}</div>
        <div class="table-wrap">
            <table class="tbl perm-table">
                <thead>
                    <tr>
                        <th>الوحدة</th>
                        @foreach ($permActions as $aKey => $aLabel)
                            <th style="text-align:center;">{{ $aLabel }}</th>
                        @endforeach
                        <th style="text-align:center;">الكل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $resKey => $resLabel)
                        <tr>
                            <td>{{ $resLabel }}</td>
                            @foreach ($permActions as $aKey => $aLabel)
                                <td style="text-align:center;">
                                    <input type="checkbox" class="perm-cb" name="permissions[{{ $resKey }}][]" value="{{ $aKey }}"
                                        {{ in_array($aKey, $userPerms[$resKey] ?? []) ? 'checked' : '' }}>
                                </td>
                            @endforeach
                            <td style="text-align:center;">
                                <input type="checkbox" onchange="toggleRow(this)" title="تحديد الكل">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
<div class="form-actions">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-light">إلغاء</a>
</div>

<script>
    function toggleRow(master) {
        master.closest('tr').querySelectorAll('.perm-cb').forEach(function (cb) { cb.checked = master.checked; });
    }
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.perm-table tbody tr').forEach(function (row) {
            var cbs = row.querySelectorAll('.perm-cb');
            var master = row.querySelector('td:last-child input[type=checkbox]');
            if (master && cbs.length) {
                master.checked = Array.from(cbs).every(function (c) { return c.checked; });
            }
        });
    });
</script>
