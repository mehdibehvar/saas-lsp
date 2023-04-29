@include('layout.header')
<body class="dash-base sidebar-expanded">
@include('layout.quickbar')
<div class="dash-screen">
    @include('layout.navbar')
    @include('layout.sidebar')
    @yield('content')
    @yield('modals')
</div>
@include('layout.footer')
</body>
</html>
