<div class="dash-navbar">
    <i class="btn-circle sidebar-toggle reverse-theme si-menu-r d-flex d-md-none"
       onclick="$('body').toggleClass('sidebar-expanded')"></i>
    @yield('breadcrumb')
    <a href="{{ client_url() }}" class="navbar-brand me-auto ms-4"
       style="background-image: url({{ setting('logo_url') }})" target="_blank"></a>
    <x-theme-changer/>
    {{--    <div class="btn-circle dropdown left me-auto me-lg-0" data-jsc="dropdown">--}}
    {{--        <i class="si-bell-r top-pos-2 position-relative"></i>--}}
    {{--        <div class="menu">--}}
    {{--            <a href="">--}}
    {{--                دوره‌های من--}}
    {{--            </a>--}}
    {{--            <a href="">--}}
    {{--                مدیریت--}}
    {{--            </a>--}}
    {{--            <a href="">--}}
    {{--                مشتریان--}}
    {{--            </a>--}}
    {{--            <div class="separator"></div>--}}
    {{--            <a href="">--}}
    {{--                آموزش--}}
    {{--            </a>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    @include('layouts.partials._profile-menu')
</div>
