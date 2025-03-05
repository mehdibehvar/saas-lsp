<p class="profile name">{{ auth()->user()?->full_name }}</p>
<div class="btn-circle dropdown user left me-auto me-lg-0" data-jsc="dropdown">
    <img src="{{ auth()->user()?->avatar_image['url'] ?? '' }}" alt="" class="avatar">
    <div class="menu lg">
        <a href="{{ safe_route('me.profile') }}" class="header">
            <img class="avatar xxl fs-8" src="{{ auth()->user()?->avatar_image['url'] ?? '' }}" alt="{{ auth()->user()?->real_name }}">
            <div class="text pe-1 p-md-0">
                <div class="title truncate pt-2">
                    {{ auth()->user()?->full_name }}
                </div>
                <div class="subtitle truncate">{{ auth()->user()?->email }}</div>
                <div class="subtitle truncate">{{ auth()->user()?->mobile }}</div>
            </div>
        </a>
        <a href="{{ safe_route('me.profile') }}">
            <i class="icon si-profile"></i>
            ویرایش/تکمیل پروفایل
        </a>
        <div class="separator"></div>
        <a href="{{ safe_route('dashboard') }}">
            <i class="icon si-dashboard"></i>
            داشبورد
        </a>
        <a href="{{ client_url() }}">
            <i class="icon si-home"></i>
            صفحه اصلی
        </a>
        {{--        <a href="{{ safe_route('bpms.task.list') }}">--}}
        {{--            <i class="icon si-chart-bar"></i>--}}
        {{--            وظایف من--}}
        {{--        </a>--}}
        <a href="{{ safe_route('me.enrollment.list') }}">
            <i class="icon si-video-queue"></i>
            دوره‌های من
        </a>
        <a href="{{ safe_route('support.topic.list') }}">
            <i class="icon si-comment-text"></i>
            سوالات و پشتیبانی
        </a>
        <a href="{{ safe_route('me.enrollment.stats') }}">
            <i class="icon si-chart-column"></i>
            آمار و فاکتورها
        </a>
        @if(Cache::get(config('user.main_user_id')))
            <a href="{{ safe_route('core.user.login-as-yourself') }}" class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                بازکشت به حساب کابری خود
            </a>
        @endif
        @if(user_is_a_manager())
            <form action="{{ route('client.cache.cleaner') }}" class="ajax-form"
                  method="post" data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                <button class="text-warning p-0">
                    <i class="icon si-trash text-warning"></i>
                    <span>حذف کش کلاینت</span>
                </button>
            </form>
        @endif
            <button  class="logout_btn btn d-flex justify-content-start text-danger">
                <i class="icon si-sign-out text-danger"></i>
                خروج از سایت
            </button>
    </div>
</div>
