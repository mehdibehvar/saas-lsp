@extends('layouts.base')
@section('title', 'گزارشات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items',['گزارشات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable si-file-agreement">
        <section>
            <?= SCREEN_ALERT('si-plug-slash-r', '۴۰۴', 'صفحه مورد نظر یافت نشد') ?>
        </section>
    </div>
@endsection
