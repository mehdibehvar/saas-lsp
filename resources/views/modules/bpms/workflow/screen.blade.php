@extends('layouts.base')

@section('title', 'پیگیری‌های '.$workflow->type->toPersian())

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '.$workflow->type->toPersian()])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable" style="height: calc(100vh - var(--navbar-height));">
        <section class="parent h-100">
            @relativeInclude('screen-partials._screen-header')
            <div class="board">
                <div class="board-list toggle padding-x">
                    <div class="board-list-header padding-y px-0">
                        <input class="sm border-0 bg-primary-30" type="text" placeholder="برای جستجو تایپ کن ...">
                        <button class="sm btn-light-primary" onclick="toggleClass(this, '.board-list.toggle', 'active')">بستن</button>
                    </div>
                    <img class="w-50 m-auto d-none" src="{{  asset('img/icons/board-card.svg') }}" alt="">

                    <div class="board-list-cards mx-0 px-0" data-simplebar data-simplebar-direction="rtl">
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-card task-item" data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/core/bpms/workflow/2/28642/task-modal&quot;}">
                            <div class="title">
                                <img class="avatar" src="https://www.gravatar.com/avatar/1668d10b78a63b24fd587a2e07875196.jpg?s=80&amp;d=mp&amp;r=g" alt="reza">
                                <span>reza</span>
                                <i class="si-user-check text-primary-85 me-auto"></i>
                            </div>
                            <div class="content">
                                <small class="subtitle">جاوا اسکریپت (Vanilla JS)</small>
                                <p class="paragraph"></p>
                                <small class="subtitle fw-600">
                                    <div class="me-auto">
                                        <div class="board-badge ps-1 fs-13 m-0">
                                            <span class="pe-1 text-secondary-70 fa-number">۰</span>
                                            <i class="si-call-calling-r text-secondary-70 fs-12"></i>
                                        </div>
                                        <small class="board-badge bg-primary">متوسط</small>
                                    </div>
                                </small>
                            </div>
                            <small class="subtitle">
                                <img class="avatar xs" src="https://www.gravatar.com/avatar/e40c46ad70654b48f3049240d80f0b7f.jpg?s=80&amp;d=mp&amp;r=g" alt="لقمان آوند">
                                <span>لقمان آوند</span>
                                <div class="subtitle sm me-auto">
            <span class="text-danger">
                ۳ ساعت پیش
            </span>
                                </div>
                            </small>
                            <div class="board-btn square dropdown left">
                                <i class="si-copy-r"></i>
                                <div class="menu" style="width: 250px">
                                    <div class="sm ltr">
                    <span class="truncate">
                        <span>شناسه کاربر: </span>
                        <span>28642</span>
                    </span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="28642"></i>
                                    </div>
                                    <div class="sm ltr">
                                        <span class="truncate fa-number">۰۹۱۶۸۱۶۷۴۲۶</span>
                                        <i class="si-copy-r ms-auto cursor-pointer" data-jsc="copy" data-value="09168167426"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="board-footer py-3">
                        <div class="t-subtitle text-primary-50 w-100 text-center justify-content-center">
                            ۲۳۴ تسک یافت شده
                        </div>
                    </div>
                </div>
                @foreach($workflow->states as $state)
                    @relativeInclude('screen-partials._board-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal lg" id="create_task">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>ایجاد تسک {{ $workflow->name_fa }}</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content task-form-wrapper">
                @relativeInclude('screen-partials._task-form', ['task' => null])
            </div>
        </div>
    </div>
    <div class="modal xl flex-column justify-content-start" id="task-details"></div>
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script>
        $(document).ready(function () {
            $(document).on('click', '[data-jsc=tabs-modal] .board-tabs-vertical .item', function (e) {
                e.preventDefault();
                let parent = $(this).closest("[data-jsc=tabs-modal]");
                parent.find('.board-tabs-vertical .item').removeClass('active');
                $(this).addClass('active');
                parent.find("> * > .tab-contents > .tab-content").removeClass('active');
                parent.find("> * > .tab-contents > .tab-content:eq(" + (($(this).index())-1) + ")").addClass('active');
            });

            $('select.user').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('select.owner').select2({
                ajax: {
                    url: '{{ route('bpms.workflow.task.available.owners', $workflow->id) }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('.related_to').select2({
                placeholder: 'انتخاب محصول',
                selectionCssClass: "sm",
                ajax: {
                    url: '{{ route('getAvailableForPurchase') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.table + ',' + item.id,
                                text: item.table_fa + ' > ' + item.title,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $(document).on('change', '.related_to', function () {
                let _this = $(this),
                    value = _this.val(),
                    values = value.split(',');

                _this.parent().find('input[name=entity_type]').val(values[0]);
                _this.parent().find('input[name=entity_id]').val(values[1]);
            });

            $(document).on('click', '.task-item', function () {
                let target = $(this).data('target');

                $(target).addClass('show').show();
            });
        });
    </script>
    @include('Script::simplebar')
@endpush
