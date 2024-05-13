<div class="btn-circle dropdown user left me-auto me-lg-0" data-jsc="dropdown">
    <img src="{{ auth()->user()?->avatar_url }}" alt="" class="avatar">
    <div class="menu lg">
        <a href="{{ safe_route('me.profile') }}" class="header">
            <img class="avatar xxl" src="{{ auth()->user()?->avatar_url }}" alt="{{ auth()->user()?->real_name }}">
            <div class="text pe-1 p-md-0">
                <div class="title truncate pt-2">
                    {{ auth()->user()?->real_name }}
                </div>
                <div class="subtitle truncate">{{ auth()->user()?->email }}</div>
            </div>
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
        @if(session()->has('login_as_yourself'))
            <a href="{{ safe_route('core.user.login-as-yourself') }}" class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                بازکشت به حساب کابری خود
            </a>
        @endif

        {{--        <a href="{{ safe_route('auth.logout') }}" class="text-danger">--}}
        {{--            <i class="icon si-sign-out text-danger"></i>--}}
        {{--            خروج از سایت--}}
        {{--        </a>--}}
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

        <form action="{{ safe_route('auth.logout') }}" class="ajax-form" method="get" data-jsc="ajax-form"
              data-after-success="refresh">
            @csrf
            <button class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                خروج از سایت
            </button>
        </form>
    </div>
</div>
