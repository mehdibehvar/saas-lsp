<div class="dash-navbar">
    <i class="btn-circle sidebar-toggle si-menu-r d-flex d-md-none"></i>
    @include('app.default.layout.partials._dashboard-menu')
    <a href="" class="navbar-brand me-auto ms-4"></a>
    <div class="btn-circle dropdown left me-auto me-md-0" data-jsc="dropdown">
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
    @include('app.default.layout.partials._profile-menu')
</div>
