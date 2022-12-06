<tr>
    <td class="lh-1-75">
        <span class="fw-700 d-block">مدیر آموزش</span>
        <span class="text-secondary-70"><?= FAKER('role') ?></span>
    </td>
    <td class="lh-1-75 px-5" style="white-space: inherit;">
        <?php for ($b = 1;
                   $b <= rand(5, 30);
                   $b++): ?>
        <span class="badge-secondary-light sm"><?= FAKER('role') ?></span>
        <?php endfor; ?>
    </td>
    <td>
        <a href="{{ route('core.role.edit', rand(1,100)) }}" title="ویرایش دسترسی‌ها"
           class="btn-circle sm si-edit-3"></a>
    </td>
</tr>
