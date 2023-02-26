@include('app.default.layout.header')
<body class="dash-base sidebar-expanded">
@include('app.default.layout.quickbar')
<div class="dash-screen">
    @include('app.default.layout.navbar')
    @include('app.default.layout.sidebar')
    @yield('content')
    @yield('modals')
</div>
@include('app.default.layout.footer')
</body>
</html>
