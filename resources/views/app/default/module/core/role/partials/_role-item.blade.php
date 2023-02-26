<tr>
    <td class="lh-1-75">
        <span class="fw-700 d-block">{{ $role->name_fa }}</span>
        <span class="text-secondary-70">{{ $role->name_en }}</span>
    </td>
    <td class="lh-1-75 px-5" style="white-space: inherit;">
        @foreach($role->permissions as $permission)
            <span class="badge-secondary-light sm">{{ $permission }}</span>
        @endforeach
    </td>
    <td>
        <a href="{{ route('core.role.edit', $role->name_en) }}" title="ویرایش دسترسی‌ها" class="btn-circle sm si-edit-3"></a>
    </td>
</tr>
