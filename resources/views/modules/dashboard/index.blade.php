@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد'])
    @endcomponent
@endsection
@section('header')
    <link rel="stylesheet" href="{{ asset('css/custom/hlms/style.min.css') }}">
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            @foreach($widgets as $widget)
                <x-dynamic-component :component="$widget"/>
            @endforeach

            @if(auth()->user()->hasPosition('platform_owner'))
                <div class="card-add-section justify-content-center py-5"
                     data-jsc="modal#widget-manager">
                    <i class="si-plus-r"></i><span class="title">افزودن</span>
                </div>
            @endif
        </section>
    </div>
@endsection

@section('modals')
    @if(auth()->user()->hasPosition('platform_owner'))
        <x-widget-manager/>
    @endif
@endsection

@section('footer')
    @include('Script::date-picker')
    @include('Script::apexcharts')
@endsection
