<!doctype html>
<html dir="rtl" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - {{ setting('brand_name_'.config('app.locale')) }}</title>
    <meta name="description" content="{{ setting('site_description') }}">
    <link rel="stylesheet" href="<?=asset('css/style.css')?>">
    <link rel="dns-prefetch" id="storage_url" href="{{ config('filesystems.disks.uploader.base_url') }}" />
    <link rel="preconnect" href="{{ config('filesystems.disks.uploader.base_url') }}" />
    <x-current-theme />

    @yield('header')
</head>

