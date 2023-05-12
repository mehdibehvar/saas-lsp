@include('layouts.header')
<body class="dash-base">
@include('layouts.quickbar')
<div class="dash-screen">
    @include('layouts.navbar')
    @include('layouts.sidebar')
    @yield('content')
    @yield('modals')
</div>
@include('layouts.footer')
</body>
</html>
