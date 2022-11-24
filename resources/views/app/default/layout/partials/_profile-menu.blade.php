<div class="btn-circle dropdown user left">
    <img src="<?=app_asset_url('img/demo/avatar/6.png')?>" alt="" class="avatar">
    <div class="menu lg">
        <a href="<?=site_url('s')?>" class="header">
            <img class="avatar xxl d-none d-md-flex" src="<?=app_asset_url('img/demo/avatar/6.png')?>" alt="">
            <div class="text pe-1 p-md-0">
                <div class="title truncate pt-2">لقمان آوند</div>
                <div class="subtitle truncate">avand.loghman@gmail.com</div>
            </div>
        </a>
        <div class="separator"></div>
        <a href="">
            <i class="icon si-dashboard"></i>
            داشبورد
        </a>
        <a href="{{ route('me-profile') }}">
            <i class="icon si-user"></i>
            پروفایل / ویرایش
        </a>
        <a href="">
            <i class="icon si-chart-bar"></i>
            وظایف من
        </a>
        <a href="{{ route('me-enrollments-list') }}">
            <i class="icon si-video-queue"></i>
            دوره‌های من
        </a>
        <a href="">
            <i class="icon si-comment-text"></i>
            پشتیبانی
        </a>
        <a href="">
            <i class="icon si-invoice"></i>
            فاکتورهای مالی
        </a>
        <a href="">
            <i class="icon si-chart-column"></i>
            درآمدهای من
        </a>
        <a href="" class="text-danger">
            <i class="icon si-sign-out text-danger"></i>
            خروج از سایت
        </a>
    </div>
</div>
