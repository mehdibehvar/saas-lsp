@include('app.default.layout.header')
<body class="dash-base sidebar-expanded">
@include('app.default.layout.quickbar')
<div class="dash-screen">
    @include('app.default.layout.navbar-dashboard')
    @include('app.default.layout.sidebar')
    @yield('content')
</div>
@include('app.default.layout.footer')
@include('app.default/scripts/magic-suggest')
@include('app.default/scripts/date-picker')
@include('app.default/scripts/chartjs')
</body>
</html>
