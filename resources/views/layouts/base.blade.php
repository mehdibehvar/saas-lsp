@include('layouts.header')
@routes
<body
    class="dash-base sidebar-expanded @yield('body-class') {{ request()->routeIs([
        'hlms.show',
        'me.enrollment.screen',
        'core.user.import',
        'lms.product.catalogue-and-banner.form',
        'course.item',
        'bpms.workflow.screen',
        'survey.builder',
        'survey.builder',
    ])
        ? ''
        : '' }}"
    >
    @php($menus = routes())
    <x-quickbar-links :menus="$menus"/>
    <div class="dash-screen" id="uploader_app">
        @include('layouts.navbar')
        @include('layouts.sidebar',$menus)
        @yield('content')
        @yield('modals')
    </div>
    @include('layouts.footer')
    @stack('scripts')
    @include('components.error-messages')
</body>
</html>
