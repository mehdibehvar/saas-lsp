<div class="me-auto d-flex align-items-center px-3 fs-14 text-secondary-50">
    <div class="mx-1 p-2">
        <span>ماژول: </span>
        {{ $platformCounts['module'] }}
    </div>
    <div class="mx-1">
        <span>ساب ماژول: </span>
        {{ $platformCounts['sub_module'] }}
    </div>
    <div class="mx-1">
        <span>موجودیت: </span>
        {{ $platformCounts['entity'] ?? null }}
    </div>
</div>
