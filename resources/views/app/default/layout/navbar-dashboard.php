<div class="dash-navbar">
    <i class="btn-circle sidebar-toggle si-menu-r d-flex d-md-none"></i>
    <div class="btn transparent dropdown right">
        داشبوردهای من
        <i class="si-chevron-down-r"></i>
        <div class="menu">
            <a href="/app?r=subscriber">
                داشبورد کاربر
            </a>
            <a href="/app?r=administrator">
                داشبورد مدیریت
            </a>
            <a href="/app?r=marketing_manager">
                داشبورد مارکتینگ
            </a>
            <a href="/app?r=teacher">
                داشبورد مدرس
            </a>
            <a href="/app?r=mentor">
                داشبورد منتور
            </a>
        </div>
    </div>
    <a href="" class="navbar-brand me-auto ms-4"></a>
    <div class="btn-circle dropdown left me-auto me-md-0">
        <i class="si-bell-r top-pos-2 position-relative"></i>
        <div class="menu">
            <a href="">
                دوره‌های من
            </a>
            <a href="">
                مدیریت
            </a>
            <a href="">
                مشتریان
            </a>
            <div class="separator"></div>
            <a href="">
                آموزش
            </a>
        </div>
    </div>
    <div class="btn-circle dropdown user left">
        <img src="<?=ASSETS_URL()?>img/demo/avatar/6.png" alt="" class="avatar">
        <div class="menu lg">
            <a href="<?=site_url()?>views/dashboard/me/profile" class="header">
                <img class="avatar xxl d-none d-md-flex" src="<?=ASSETS_URL()?>img/demo/avatar/6.png" alt="">
                <div class="text pe-1 p-md-0">
                    <div class="title truncate pt-2">لقمان آوند</div>
                    <div class="subtitle truncate">avand.loghman@gmail.com</div>
                </div>
            </a>
            <div class="separator"></div>
            <a href="<?=site_url()?>views/dashboard">
                <i class="icon si-dashboard"></i>
                داشبورد
            </a>
            <a href="<?=site_url()?>views/dashboard/me/profile">
                <i class="icon si-user"></i>
                پروفایل / ویرایش
            </a>
            <a href="<?=site_url()?>views/dashboard/customers/tasks">
                <i class="icon si-chart-bar"></i>
                وظایف من
            </a>
            <a href="<?=site_url()?>views/dashboard/me/enrollments">
                <i class="icon si-video-queue"></i>
                دوره‌های من
            </a>
            <a href="<?=site_url()?>views/dashboard/support">
                <i class="icon si-comment-text"></i>
                پشتیبانی
            </a>
            <a href="<?=site_url()?>views/dashboard/me/my-invoices">
                <i class="icon si-invoice"></i>
                فاکتورهای مالی
            </a>
            <a href="<?=site_url()?>views/dashboard/me/my-income">
                <i class="icon si-chart-column"></i>
                درآمدهای من
            </a>
            <a href="<?=site_url()?>views/dashboard/me/my-income" class="text-danger">
                <i class="icon si-sign-out text-danger"></i>
                خروج از سایت
            </a>
        </div>
    </div>
</div>