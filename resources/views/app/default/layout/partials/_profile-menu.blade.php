<div class="btn-circle dropdown user left" data-jsc="dropdown">
    <img src="<?=app_asset_url('img/demo/avatar/6.png')?>" alt="" class="avatar">
    <div class="menu lg">
        <a href="{{ route('me.profile') }}" class="header">
            <img class="avatar xxl d-none d-md-flex" src="<?=app_asset_url('img/demo/avatar/6.png')?>" alt="">
            <div class="text pe-1 p-md-0">
                <div class="title truncate pt-2">
                    {{ auth()->user()?->real_name }}
                </div>
                <div class="subtitle truncate">{{ auth()->user()?->email }}</div>
            </div>
        </a>
        <div class="separator"></div>
        <a href="{{ route('dashboard.subscriber') }}">
            <i class="icon si-dashboard"></i>
            داشبورد
        </a>
        <a href="{{ route('bpm.task.list') }}">
            <i class="icon si-chart-bar"></i>
            وظایف من
        </a>
        <a href="{{ route('me.enrollment.list') }}">
            <i class="icon si-video-queue"></i>
            دوره‌های من
        </a>
        <a href="{{ route('support.topic.list') }}">
            <i class="icon si-comment-text"></i>
            پشتیبانی
        </a>
        <a href="">
            <i class="icon si-invoice"></i>
            فاکتورهای مالی
        </a>
        <a href="{{ route('me.income.list') }}">
            <i class="icon si-chart-column"></i>
            درآمدهای من
        </a>
        @if(session()->has('login_as_yourself'))
            <a href="{{ route('core.user.login-as-yourself') }}" class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                بازکشت به حساب کابری خود
            </a>
        @endif

{{--        <a href="{{ route('auth.logout') }}" class="text-danger">--}}
{{--            <i class="icon si-sign-out text-danger"></i>--}}
{{--            خروج از سایت--}}
{{--        </a>--}}
        <form action="{{ route('auth.logout') }}" class="ajax-form" method="get" data-jsc="ajax-form"
              data-after-success="refresh">
            @csrf
            <button class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                خروج از سایت
            </button>
        </form>
    </div>
</div>
