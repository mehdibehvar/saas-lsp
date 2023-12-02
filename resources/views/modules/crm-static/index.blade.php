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
            <div class="col-lg-2 col-md-4 col-sm-5">
                <select name="" class="sm b-0">
                    <option value="">تسک‌های فروش</option>
                </select>
            </div>
            <form class="col-lg-3 col-md-4 col-sm-5 sm" action="" method="get">
                <div class="input-group sm b-0">
                    <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="">
                    <button class="sm si-search-r"></button>
                </div>
            </form>
            <div class="col-lg-7 col-md-4 col-sm-2 align-items-center d-flex justify-content-end gap-5">
                    <span class="t-title text-secondary-50 d-none d-lg-flex">امروز، ۲۸ تیرماه ۱۴۰۲
                        <span class="text-secondary">(۲۴ تسک)</span>
                    </span>
                <button class="sm btn-primary dropdown left w-100 w-sm-fit mb-2 mt-3 m-sm-0">
                    <i class="si-plus-r"></i>
                    جدید
                    <div class="menu closeable">
                        <a href="#">تسک فروش</a>
                        <a href="#">تسک crm</a>
                        <a href="#">و ...</a>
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
                    <div class="board-list-cards" id="a-1" data-simplebar data-simplebar-direction='rtl'>
                        @for($i=0;$i<=1000;$i++)
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="board-list-card">
                                <span class="title">
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
                                    <img class="avatar xs" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                    {{ FAKER('full_name') }}
                                    <small class="subtitle sm me-auto">{{ PERSIAN_NUMBER(rand(1,59)).' دقیقه دیگر' }}</small>
                                </small>
                                <div class="board-btn square dropdown left">
                                    <i class="si-copy-r"></i>
                                    <div class="menu">
                                        <a class="sm ltr" href="tel:09168167426">
                                            <span class="truncate">۰۹۱۶۸۱۶۷۴۲۶</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="09168167426"></i>
                                        </a>
                                        <a class="sm ltr" href="mailto:miladboshaghh@gmail.com">
                                            <span class="truncate">miladboshaghh@gmail.com</span>
                                            <i class="si-copy-r ms-auto" data-jsc="copy" data-value="miladboshaghh@gmail.com"></i>
                                        </a>
                                    </div>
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
                                        <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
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
    <div class="modal xl flex-column justify-content-start">
        <div data-jsc="tabs-modal" class="row justify-content-between align-items-stretch">
            <div class="col-xxl-2-5 col-lg-4">
                @relativeInclude('partials.sidebar')
                <div class="mt-4 mb-2 mb-xl-0 row">
                    <div class="col-6">
                        <a href="#" class="btn sm b-0 w-100" data-tooltip="عنوان تسک">
                            <i class="si-chevron-right-r"></i>
                            تسک قبلی
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn sm b-0 w-100" data-tooltip="عنوان تسک">
                            تسک بعدی
                            <i class="si-chevron-left-r"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xxl-9-5 col-lg-8">
                <div class="pe-0 pe-lg-4 tab-contents">
                    <div class="tab-content active">
                        @relativeInclude('partials.user-file._index')
                    </div>
                    <div class="tab-content">
                        @relativeInclude('partials.referral._index')
                    </div>
                    <div class="tab-content">
                        @relativeInclude('partials.enrollment._index')
                    </div>
                    <div class="tab-content">
                        @relativeInclude('partials.discount._index')
                    </div>
                    <div class="tab-content">
                        @relativeInclude('partials.message._index')
                    </div>
                    <div class="tab-content">
                        @relativeInclude('partials.edit._index')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <script type="module">
        $(document).on('click', '[data-jsc=tabs-modal] .board-tabs-vertical .item', function (e) {
            e.preventDefault();
            let parent = $(this).closest("[data-jsc=tabs-modal]");
            parent.find('.board-tabs-vertical .item').removeClass('active');
            $(this).addClass('active');
                parent.find("> * > .tab-contents > .tab-content").removeClass('active');
            parent.find("> * > .tab-contents > .tab-content:eq(" + (($(this).index())-1) + ")").addClass('active');
        });
    </script>
    @include('Script::date-picker')
@endsection
