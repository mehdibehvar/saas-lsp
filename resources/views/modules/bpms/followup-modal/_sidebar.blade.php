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
        <span
            class="badge-{{ $task->priority->getColorClass() }}-light sm me-auto">{{ $task->priority->toPersian() }}</span>
    </li>
</ul>
<ul class="board-tabs-vertical">
    <li class="header py-lg-4 flex-wrap">
        <div class="avatar-info xxl p-0">
            <img class="avatar ms-2" alt="{{ $task->username }}"
                src="{{ $task->user?->avatar_image['url'] ?? \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}">
            @if ($task->current_success_probability)
                <div data-tooltip="{{ $task->current_success_probability->toPersian() }}" class="info bg-white"
                    style="background-image: url({{ $task->current_success_probability->toImage()->getViteUrl() }}) !important;opacity: 1 !important;">
                </div>
            @endif
            @if ($task->pinned)
                <img src="{{ Vite::image('icons/pin.svg') }}" alt="Pinned" class="position-absolute"
                    style="width: 18px;z-index: 999;bottom: 0;right: 30px;">
            @endif
        </div>
        <span class="title lg d-flex flex-column">
            <span>{{ $task->username }}</span>
            <a href="tel:{{ $task->mobile }}" class="subtitle pt-1 fs-16">{{ to_persian($task->mobile) }}</a>
        </span>
        <button class="btn-circle si-menu-r fs-24 me-auto scale-120 d-lg-none"
            onclick="$('.crm-sidebar-item').toggleClass('d-lg-flex d-none')"></button>
        @relativeInclude('user-tags._index')
    </li>
    <li class="item crm-sidebar-item d-lg-flex d-none {{ !isset($currentTab) || in_array($currentTab, ['waiting', 'followups']) ? 'active' : '' }}">
        <i class="si-clipboard-text-r"></i>
        <span class="title">پرونده کاربر</span>
    </li>

    <li id="proforma-invoice-tab" class="item crm-sidebar-item d-lg-flex d-none {{ isset($currentTab) && $currentTab == 'invoice' ? 'active' : '' }}">
        <i class="si-invoice-r"></i>
        <span class="title">صدور پیش فاکتور</span>
    </li>
    <li class="item crm-sidebar-item d-lg-flex d-none {{ isset($currentTab) && $currentTab == 'open-tasks' ? 'active' : '' }}">
        <i class="si-book-open-r"></i>
        <span class="title">تسک های کاربر</span>
    </li>
    <li class="item crm-sidebar-item d-lg-flex d-none {{ isset($currentTab) && $currentTab == 'enrollments' ? 'active' : '' }}">
        <i class="si-credit-card-r"></i>
        <span class="title">خریدها و اقدامات کاربر</span>
    </li>
    {{--    <li class="item crm-sidebar-item d-lg-flex d-none {{ isset($currentTab) && $currentTab == 'notices' ? 'active' : '' }}">
        <i class="si-comment-text-r"></i>
        <span class="title">ارسال پیام</span>
    </li> --}}
    <li class="item crm-sidebar-item d-lg-flex d-none {{ isset($currentTab) && $currentTab == 'task-data' ? 'active' : '' }}">
        <i class="si-info-r"></i>
        <span class="title">اطلاعات تسک</span>
    </li>
    <li class="d-flex justify-content-around crm-sidebar-item d-lg-flex d-none" style="cursor: default">
        @if ($canEditTask)
            <i data-tooltip="ویرایش اطلاعات تسک"
                class="item si-edit-3 px-2 cursor-pointer {{ isset($currentTab) && $currentTab == 'edit-task' ? 'active' : '' }}"></i>
        @endif
        <i data-tooltip="پیامک های ارسالی کاربر" data-jsc="ajax-request" data-method="get" data-after-success="replace"
            data-target="#received-sms-codes" data-stable="true"
            data-ajax='{"route": "{{ safe_route('bpms.workflow.task.received-sms.list', ['search' => $task->mobile]) }}"}'
            class="item si-comment-text px-2 cursor-pointer"></i>
        <i data-tooltip="صدور کدتخفیف"
            class="item si-procent-circle px-2 cursor-pointer {{ isset($currentTab) && $currentTab == 'coupons' ? 'active' : '' }}"></i>
        @if (null !== $task->user)
            <i data-tooltip="ویرایش اطلاعات کاربر" class="item si-user-arrow-bl open-tab-user-edit px-2 cursor-pointer"></i>
        @endif
    </li>
</ul>

<style>
    .board-tabs-vertical>li>i.item.active {
        color: var(--primary);
    }
</style>
