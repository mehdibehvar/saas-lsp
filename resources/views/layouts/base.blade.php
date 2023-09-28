@include('layouts.header')
<body
    class="dash-base {{ request()->routeIs([
    'hlms.show',
    'me.enrollment.screen',
    'core.user.import',
    'lms.product.catalogue-and-banner.form',
    'course.item',
    'bpms.workflow.screen',
    'survey.builder',
    'survey.builder',
    ]) ? 'sidebar-expanded' : '' }}">
<x-quickbar-links/>
<div class="dash-screen">
    @include('layouts.navbar')
    @include('layouts.sidebar')
    @yield('content')
    @yield('modals')
</div>
@include('layouts.footer')
@stack('scripts')
</body>
</html>
