<!DOCTYPE html>
<html dir="rtl" lang="fa">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta property="user_id" content="{{$userId}}">

    {{--    <title>@yield('title') - {{ setting('brand_name_' . config('app.locale')) }}</title>--}}
{{--    <meta name="description" content="{{ setting('site_description') }}">--}}
{{--    @vite(['resources/assets/js/jquery.js', 'resources/assets/js/app.js'])--}}

{{--    @yield('header')--}}
</head>

<body class="bg-transparent">
    <div id="app">

    </div>
    @include('Script::vue-template')
</body>

</html>
