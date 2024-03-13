<!DOCTYPE html>
<html dir="rtl" lang="fa">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - {{ setting('brand_name_' . config('app.locale')) }}</title>
    <meta name="description" content="{{ setting('site_description') }}">
    @vite(['resources/assets/css/app.scss', 'resources/assets/js/jquery.js', 'resources/assets/js/app.js'])
    <link rel="dns-prefetch" id="storage_url" href="{{ base_storage_url() }}" />
    <link rel="preconnect" href="{{ base_storage_url() }}" />
    <meta name="_token" content="{{ csrf_token() }}" />
    <x-current-theme />

    @yield('header')
</head>

<body class="bg-transparent">
    <div id="app">
        <v-lottory>

        </v-lottory>
    </div>
    @include('Script::vue-template')
</body>

</html>
