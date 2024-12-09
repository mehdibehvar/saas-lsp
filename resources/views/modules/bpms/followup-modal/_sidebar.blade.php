<ul class="board-tabs-vertical mb-2 b-0 bg-{{ $task->priority->getColorClass() }}-30"
    data-tooltip="
    تاریخ ایجاد تسک: {{ nice_date($task->created_at) }}
    \
    ایجاد کننده تسک: {{ $task->creator?->display_name ?? config('user.system_name') }}
    \
    تاریخ پیگیری بعدی {{ nice_date($task->next_followup_date, '%d %B Y h:i') }}
    ">
    <li class="header">
        <span class="subtitle">{{ $task->state->name_fa }}</span>
        <span class="badge-{{ $task->priority->getColorClass() }}-light sm me-auto">{{ $task->priority->toPersian() }}</span>
    </li>
</ul>
<ul class="board-tabs-vertical">
    <li class="header py-4">
        <div class="avatar-info xxl p-0">
            <img class="avatar ms-2" alt="{{ $task->username }}"
                 src="{{ $task->user?->avatar_image['url'] ?? \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}">
            @if($task->current_success_probability)
                <div data-tooltip="{{ $task->current_success_probability->toPersian() }}" class="radio-image info"
                     style="background-image: url({{ $task->current_success_probability->toImage() }}) !important;opacity: 1 !important;"></div>
            @endif
            @if($task->pinned)
                <img src="{{ Vite::image('icons/pin.svg') }}"
                     alt="Pinned" class="position-absolute"
                     style="width: 18px;z-index: 999;bottom: 0;right: 30px;">
            @endif
        </div>
        <span class="title lg d-flex flex-column">
            <span>{{ $task->username }}</span>
            <a href="tel:{{ $task->mobile }}" class="subtitle pt-1 fs-16">{{ to_persian($task->mobile) }}</a>
        </span>
        @if(null !== $task->user)
            <i data-tooltip="ویرایش اطلاعات کاربر"
               class="si-edit-r me-auto cursor-pointer
                open-tab-user-edit {{ isset($currentTab) && $currentTab == 'edit-user' ? 'text-primary' : '' }}"></i>
        @endif
    </li>
    <li class="item {{ !isset($currentTab) || $currentTab == 'followups' ? 'active' : '' }}">
        <i class="si-clipboard-text-r"></i>
        <span class="title">پرونده کاربر</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'proforma' ? 'active' : '' }}"
        data-jsc="ajax-request" data-after-success="replace" data-method="get"
        data-target="#proforma" data-before-send="taskModalLoading"
        data-ajax='{"route": "{{ route('mg.proforma.form', $task->mobile) }}"}'>
        <i class="si-book-plus-r"></i>
        <span class="title">صدور پیش فاکتور</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'open-tasks' ? 'active' : '' }}">
        <i class="si-book-open-r"></i>
        <span class="title">تسک های باز</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'enrollments' ? 'active' : '' }}">
        <i class="si-credit-card-r"></i>
        <span class="title">خریدها و اقدامات کاربر</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'coupons' ? 'active' : '' }}">
        <i class="si-procent-circle-r"></i>
        <span class="title">صدور کد تخفیف</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'notices' ? 'active' : '' }}">
        <i class="si-comment-text-r"></i>
        <span class="title">ارسال پیام</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'task-data' ? 'active' : '' }}">
        <i class="si-info-r"></i>
        <span class="title">اطلاعات تسک</span>
    </li>
    <li class="item {{ isset($currentTab) && $currentTab == 'edit-task' ? 'active' : '' }}">
        <i class="si-edit-3-r"></i>
        <span class="title">ویرایش تسک</span>
    </li>
    <li class="item tab-user-edit d-none">
        <i class="si-user"></i>
        <span class="title">ویرایش اطلاعات کاربر</span>
    </li>
</ul>
