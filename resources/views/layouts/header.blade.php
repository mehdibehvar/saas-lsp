<!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - {{ setting('brand_name_'.config('app.locale')) }}</title>
    <meta name="description" content="{{ setting('site_description') }}">
    @vite(['resources/assets/css/app.scss',
    'resources/assets/js/jquery.js',
    'resources/assets/js/app.js','resources/assets/js/app/vuejs/themes/default.js'])
    <link rel="stylesheet" href="https://up.7learn.com/1/css/panel-temp.css" />
    <link rel="dns-prefetch" id="storage_url" href="{{ base_storage_url() }}" />
    <link rel="preconnect" href="{{ base_storage_url() }}" />
    <link rel="icon" type="image/x-icon" href="{{setting('favicon')}}">
    <meta name="_token" content="{{ csrf_token() }}" />
    <x-current-theme />

    @yield('header')
</head>

