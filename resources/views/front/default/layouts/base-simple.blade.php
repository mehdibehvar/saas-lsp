@include('front.default.layouts.header')
<body class="@yield('body-class')">
@yield('content')
@yield('modals')
@include('front.default.layouts.footer')
</body>
</html>
