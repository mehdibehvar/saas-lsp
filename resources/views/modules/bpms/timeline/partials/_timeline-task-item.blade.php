@php($isMinimal = isset($mode) && $mode == 'minimal')
<div class="board-list-card task-item mt-4 {{ $isMinimal ? 'collapsed op-70 hover-op-1' : '' }}" data-jsc="ajax-request"
     data-after-success="replace" data-target="#task-details" data-ajax='{"route": "http://7learn.localhost/core/bpms/workflow/28689/task-modal"}'>
    <div class="header {{ $isMinimal ? 'ps-2' : 'padding-s' }}">
        <div class="avatar-info xl">
            <img class="avatar" src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g" alt="سیستم">
            <img src="https://panel.blue.mg/img/icons/verify.svg" class="info bg-transparent">
        </div>
        <div class="d-flex flex-column gap-3 py-2">
            <span class="title md fw-700 lh-1">{{ FAKER('full_name') }}</span>
            <small class="subtitle lh-1">الگوهای طراحی حرفه ای - PHP</small>
        </div>
        <div class="board-badge md bg-secondary-7 text-secondary-85 me-auto">
            <span class="pe-1 text-secondary-70">۰</span>
            <i class="si-call-calling-r"></i>
        </div>
        <small class="board-badge md bg-primary-7 text-primary-85">
            متوسط
        </small>
        <div class="board-badge md bg-danger-7 text-danger-85">
            ۴ هفته پیش
        </div>
        @if($isMinimal)
            <button class="sm btn-circle si-chevron-down-r btn-light-secondary transition" onclick="$(this).toggleClass('rotate-180');$(this).closest('.board-list-card').toggleClass('collapsed op-70')"></button>
        @endif
    </div>
    <div class="content">
        <div class="padding row flex-row">
            <div class="col-lg-6">
                <p class="paragraph md pt-3">با شخص تماس گرفتم و گفت توان پرداخت یکجا مبلغ دوره را ندارد</p>
            </div>
            <div class="col-lg-6 d-flex flex-column bg-secondary-3 border-radius-base padding">
                <span class="paragraph md fw-70"><span class="text-secondary">سن:</span> ۱۲</span>
                <span class="paragraph md fw-700"><span class="text-secondary">نظر شما چیست:</span> خیلی ممنونم بنظرم دوره خیلی خوبی باشه</span>
            </div>
        </div>
    </div>
    <div class="footer">
        <div class="row align-items-center padding">
            <div class="col-lg-6">
                <div class="workflow-states without-icon">
                    <span style="--theme: var(--primary-20)" data-tooltip="لقمان آوند">
                        <img src="{{ asset('img/demo/avatar/1.png') }}" alt="" class="avatar">
                    </span>
                    <span style="--theme: var(--secondary-20)">قیف فروش اصلی</span>
                    <span style="--theme: rgb(241, 188, 188)">ناموفق</span>
                </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-end">
                <div class="board-badge md bg-secondary-7 text-secondary-70 me-auto">
                    {{ to_persian(FAKER('email')) }}
                    <i class="si-email-r"></i>
                </div>
                <div class="board-badge md bg-secondary-7 text-secondary-70 me-3">
                    {{ to_persian(FAKER('mobile')) }}
                    <i class="si-smartphone-r"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="board-btn square dropdown left">
        <i class="si-copy-r"></i>
        <div class="menu" style="width: 250px">
            <div class="sm ltr">
                <span class="truncate">
                    <span>شناسه کاربر: </span>
                    <span>28636</span>
                </span>
                <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28636"></i>
            </div>
            <div class="sm ltr">
                <span class="truncate">۰۹۱۲۵۰۲۹۵۶۴</span>
                <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09125029564"></i>
            </div>
        </div>
    </div>
</div>
