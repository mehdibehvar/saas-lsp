<ul class="board-tabs-vertical mb-2 border-0 bg-{{ $task->priority->toClass() }}-30"
    data-tooltip="
    تاریخ ایجاد تسک: {{ verta($task->created_at)->format('%d %B Y') }}
    \
    ایجاد کننده تسک: {{ $task->creator->display_name }}
    \
    تاریخ پیگیری بعدی {{ verta($task->next_followup_date)->format('%d %B Y h:i:s') }}
    ">
    <li class="header">
        <span class="subtitle">{{ $task->state->name_fa }}</span>
        <span class="badge-{{ $task->priority->toClass() }}-light sm me-auto">{{ $task->priority->toPersian() }}</span>
    </li>
</ul>
<ul class="board-tabs-vertical">
    <li class="header py-4">
        <div class="avatar-info xxl">
            <img class="avatar ms-2" alt="{{ $task->full_name }}"
                 src="{{ $task->user ? $task->user->avatar : ($task->email ? \Creativeorange\Gravatar\Facades\Gravatar::get($task->email) : asset('img/gravatar.jpeg')) }}">
            <i class="info si-arrow-top-r bg-{{ $task->priority->toClass() }}"></i>
        </div>
        <span class="title lg d-flex flex-column">
            {{ $task->full_name }}
            <small class="subtitle pt-1">{{ $task->getEntityTitle() }}</small>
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
