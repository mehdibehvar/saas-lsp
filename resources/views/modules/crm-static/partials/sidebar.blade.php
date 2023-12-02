<ul class="board-tabs-vertical mb-2 b-0 bg-danger-30" data-tooltip="آخرین تاریخ پیگیری">
    <li class="header">
        <i class="si-calendar-dates-r"></i>
        <span class="subtitle">{{ FAKER('date') }}</span>
        <span class="badge-danger-light sm me-auto">اورژانسی</span>
    </li>
</ul>
<ul class="board-tabs-vertical">
    <li class="header py-3 py-md-4">
        <div class="avatar-info xxl">
            <img class="avatar ms-2" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
            <i class="info si-arrow-top-r bg-danger" data-tooltip="احتمال خرید پایین است"></i>
        </div>
        <span class="title lg d-flex flex-column">
            {{ FAKER('full_name') }}
            <small class="subtitle pt-1">{{ FAKER('course') }}</small>
        </span>
    </li>
    <li class="item active">
        <i class="si-clipboard-text-r"></i>
        <span class="title">پرونده کاربر</span>
    </li>
    <li class="item">
        <i class="si-arrow-swap-r"></i>
        <span class="title">ارجاع به همکار</span>
    </li>
    <li class="item">
        <i class="si-credit-card-r"></i>
        <span class="title">خریدهای کاربر</span>
    </li>
    <li class="item">
        <i class="si-procent-circle-r"></i>
        <span class="title">صدور کد تخفیف</span>
    </li>
    <li class="item">
        <i class="si-comment-text-r"></i>
        <span class="title">ارسال پیام</span>
    </li>
    <li class="item">
        <i class="si-edit-3-r"></i>
        <span class="title">ویرایش تسک</span>
    </li>
</ul>
