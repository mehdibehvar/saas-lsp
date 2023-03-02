@include('front.default.layouts.header')
<body class="@yield('body-class')" id="app">
@yield('content')
@yield('modals')
@include('front.default.layouts.footer')
</body>
</html>
