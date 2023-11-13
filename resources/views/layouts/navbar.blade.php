<div class="dash-navbar">
    <i class="btn-circle sidebar-toggle reverse-theme si-menu-r d-flex d-md-none"
       onclick="$('body').toggleClass('sidebar-expanded')"></i>
    @yield('breadcrumb')
    <a href="{{ client_url() }}" class="navbar-brand me-auto ms-4"
       style="background-image: url({{ setting('logo_url') }})" target="_blank"></a>
    <x-theme-changer/>
    @include('layouts.partials._profile-menu')
</div>
