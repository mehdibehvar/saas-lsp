@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد'])
    @endcomponent
@endsection
@section('header')
@endsection

@section('content')
    <div class="dash-content p-stable flex-column">
        <div class="row pt-4">
            <div class="col-lg-2">
                <select name="" class="sm border-0">
                    <option value="">تسک‌های فروش</option>
                </select>
            </div>
            <form class="col-lg-3 col-2 search-box-parent sm" action="" method="get">
                <div class="input-group sm border-0">
                    <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="">
                    <button class="sm si-search-r"></button>
                </div>
            </form>
            <div class="col-lg-7 align-items-center d-flex justify-content-end gap-5">
                    <span class="t-title text-secondary-50">امروز، ۲۸ تیرماه ۱۴۰۲
                        <span class="text-secondary">(۲۴ تسک)</span>
                    </span>
                <button class="sm btn-primary dropdown left">
                    <i class="si-plus-r"></i>
                    جدید
                    <div class="menu closeable">
                        <a class="sm" href="#">تسک فروش</a>
                        <a class="sm" href="#">تسک crm</a>
                        <a class="sm" href="#">و ...</a>
                    </div>
                </button>
            </div>
        </div>
        <div class="board">
            @php
            $level = ['ثبت نام','هوک','خرید','موفق'];
            $priority = [
                '<small class="board-badge bg-secondary-70">پایین</small>',
                '<small class="board-badge bg-primary">متوسط</small>',
                '<small class="board-badge bg-warning">بالا</small>',
                '<small class="board-badge bg-danger">اورژانسی</small>',
                ];
            @endphp
            <div class="board-list-wrapper">
                <div class="board-list">
                    <div class="board-list-header">
                        <textarea class="editable" pellcheck="false" maxlength="512">{{ $level[0] }}</textarea>
                        <div class="board-btn square flat dropdown right">
                            <i class="si-more-horiz"></i>
                            <div class="menu lg closeable">
                                    <span class="header sm">
                                        فهرست اکشن‌ها
                                        <span class="board-btn square flat close"><i class="si-cross-r"></i></span>
                                    </span>
                                <a class="sm" href="#">افزودن کارد ...</a>
                                <a class="sm" href="#">کپی لیست ...</a>
                                <a class="sm" href="#">انتقال لیست...</a>
                                <a class="sm" href="#">مشاهده</a>
                                <div class="separator"></div>
                                <a class="sm" href="#">مرتب سازی</a>
                                <div class="separator"></div>
                                <a class="sm" href="#">آرشیو کردن لیست</a>
                            </div>
                        </div>
                    </div>
                    <div class="board-list-cards" id="a-1">
                        @for($i=0;$i<=rand(1,3);$i++)
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                        {{ FAKER('full_name') }}
                                    </span>
                                <div class="content">
                                    <small class="subtitle">{{ FAKER('course') }}</small>
                                    <p class="paragraph">تماس گرفته شد و کاربر دلیل عدم خرید رو نبود سرفصل های مناسب بیان کرد</p>
                                    <small class="subtitle fw-600">
                                        <i class="si-note-text-r"></i>
                                        {{ PERSIAN_NUMBER(rand(1,20)).' پیگیری' }}
                                        {!! $priority[rand(0,3)] !!}
                                    </small>
                                </div>
                                <small class="subtitle">
                                    <img class="avatar xs" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square">
                                    <i class="si-copy-r"></i>
                                </div>
                            </div>
                        @endfor
                    </div>
                    <div class="board-list-footer">
                        <div class="board-btn flex-grow-1 justify-content-start">
                            <i class="si-plus-r lg"></i>
                            <span class="title">افزودن تسک جدید</span>
                        </div>
                        <div class="board-btn square">
                            <i class="si-border-common-r"></i>
                        </div>
                    </div>
                </div>
            </div>
            @for($ii=1;$ii<=2;$ii++)
                <div class="board-list-wrapper">
                    <div class="board-list">
                        <div class="board-list-header">
                            <textarea class="editable" pellcheck="false" maxlength="512">{{ $level[$ii] }}</textarea>
                            <div class="board-btn square flat dropdown right">
                                <i class="si-more-horiz"></i>
                                <div class="menu lg closeable">
                                    <span class="header sm">
                                        فهرست اکشن‌ها
                                        <span class="board-btn square flat close"><i class="si-cross-r"></i></span>
                                    </span>
                                    <a class="sm" href="#">افزودن کارد ...</a>
                                    <a class="sm" href="#">کپی لیست ...</a>
                                    <a class="sm" href="#">انتقال لیست...</a>
                                    <a class="sm" href="#">مشاهده</a>
                                    <div class="separator"></div>
                                    <a class="sm" href="#">مرتب سازی</a>
                                    <div class="separator"></div>
                                    <a class="sm" href="#">آرشیو کردن لیست</a>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-cards" id="a-{{$ii+1}}">
                            @for($i=0;$i<=rand(1,6);$i++)
                                <a class="board-list-card">
                                    @if($i==rand(1,6))
                                        <span class="board-alert-badge bg-success"></span>
                                    @endif
                                    <span class="title">
                                        <img class="avatar" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                        {{ FAKER('full_name') }}
                                    </span>
                                    <small class="subtitle">{{ FAKER('course') }}</small>
                                    <span class="board-btn square">
                                            <i class="si-edit-3-r"></i>
                                        </span>
                                </a>
                            @endfor
                        </div>
                        <div class="board-list-footer">
                            <div class="board-btn flex-grow-1 justify-content-start">
                                <i class="si-plus-r lg"></i>
                                <span class="title">افزودن تسک جدید</span>
                            </div>
                            <div class="board-btn square">
                                <i class="si-border-common-r"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
                <div class="board-list-wrapper">
                    <div class="board-btn lg glass flex-grow-1 justify-content-start">
                        <i class="si-plus-r lg"></i>
                        <span class="title fw-600">افزودن لیست جدید</span>
                    </div>
                </div>
        </div>
    </div>
@endsection

@section('modals')
    <div class="modal show lg flex-column">
        <div class="card">
            <div class="header bg-white" style="background: var(--danger-3)">
                <img class="avatar lg" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                {{ FAKER('full_name') }}
                {!! $priority[rand(0,3)] !!}
                <i class="close si-cross-r me-0"></i>
            </div>
            <div data-jsc="tabs" class="flex-row gap-5">
                <div class="board-tabs-vertical">
                    <div class="board-btn tab flat item ps-5 active">
                        <i class="si-clipboard-text-r"></i>
                        <span class="title">پیگیری ها</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-arrow-swap-r"></i>
                        <span class="title">ارجاع به همکار</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-comment-text-r"></i>
                        <span class="title">یادداشت ها</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-credit-card-r"></i>
                        <span class="title">خریدهای کاربر</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-gift-r"></i>
                        <span class="title">صدور کد تخفیف</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-comment-text-r"></i>
                        <span class="title">ارسال پیام</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-call-calling-r"></i>
                        <span class="title">لاگ تماس ها</span>
                    </div>
                    <div class="board-btn tab flat item ps-5">
                        <i class="si-edit-3-r"></i>
                        <span class="title">ویرایش تسک</span>
                    </div>
                </div>
                <div class="tab-content flex-grow-1 active">
                    <div class="d-none">
                        <span class="t-tile">پیگیری‌های انجام شده برای این تسک</span>
                        <div class="board-list-cards m-0 p-0 pt-3">
                            @for($i=0;$i<=rand(1,3);$i++)
                                <div class="board-list-card flat">
                                    <div class="content pt-0 mt-0" style="border-top: 0">
                                        <p class="paragraph">تماس گرفته شد و کاربر دلیل عدم خرید رو نبود سرفصل های مناسب بیان کرد</p>
                                    </div>
                                    <small class="subtitle">
                                        <img class="avatar xs" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                        {{ FAKER('full_name') }}
                                        <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                    </small>
                                    <div class="board-btn square">
                                        <i class="si-copy-r"></i>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="tab-content flex-grow-1">2</div>
                <div class="tab-content flex-grow-1">3</div>
                <div class="tab-content flex-grow-1">4</div>
                <div class="tab-content flex-grow-1">5</div>
                <div class="tab-content flex-grow-1">6</div>
                <div class="tab-content flex-grow-1">7</div>
                <div class="tab-content flex-grow-1">8</div>
            </div>
        </div>
        <div class="mt-4">
            <div class="row justify-content-between">
                <div class="col-lg-4">
                    <a href="#" class="btn sm border-0" data-tooltip="عنوان تسک">
                        <i class="si-chevron-right-r"></i>
                        تسک قبلی
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="#" class="btn sm border-0 float-start" data-tooltip="عنوان تسک">
                        تسک بعدی
                        <i class="si-chevron-left-r"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal sm  ">
        <div class="dropdown show">
            <div class="menu lg closeable position-relative">
                                    <span class="header sm">
                                        فهرست اکشن‌ها
                                        <span class="board-btn square flat close"><i class="si-cross-r"></i></span>
                                    </span>
                <a class="sm" href="#">افزودن کارد ...</a>
                <a class="sm" href="#">کپی لیست ...</a>
                <a class="sm" href="#">انتقال لیست...</a>
                <a class="sm" href="#">مشاهده</a>
                <div class="separator"></div>
                <a class="sm" href="#">مرتب سازی</a>
                <div class="separator"></div>
                <a class="sm" href="#">آرشیو کردن لیست</a>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('Script::dragula')
    <script>
        /* Custom Dragula JS */
        dragula([
            document.getElementById("a-1"),
            document.getElementById("a-2"),
            document.getElementById("a-3"),
        ]);
        removeOnSpill: false
            .on("drag", function(el) {
                el.className.replace("ex-moved", "");
            })
            .on("drop", function(el) {
                el.className += "ex-moved";
            })
            .on("over", function(el, container) {
                container.className += "ex-over";
            })
            .on("out", function(el, container) {
                container.className.replace("ex-over", "");
            });

        /* Vanilla JS to add a new task */
        function addTask() {
            /* Get task text from input */
            var inputTask = document.getElementById("taskText").value;
            /* Add task to the 'To Do' column */
            document.getElementById("to-do").innerHTML +=
                "<li class='task'><p>" + inputTask + "</p></li>";
            /* Clear task text from input after adding task */
            document.getElementById("taskText").value = "";
        }

        /* Vanilla JS to delete tasks in 'Trash' column */
        function emptyTrash() {
            /* Clear tasks from 'Trash' column */
            document.getElementById("trash").innerHTML = "";
        }
    </script>
@endsection
