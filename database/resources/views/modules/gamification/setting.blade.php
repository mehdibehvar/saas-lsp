@extends('layouts.base')
@section('title', 'تنظیمات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [ 'تنظیمات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <?= SCREEN_ALERT('si-plug-slash-r', '۴۰۴', 'صفحه مورد نظر یافت نشد') ?>
        </section>
    </div>
@endsection
