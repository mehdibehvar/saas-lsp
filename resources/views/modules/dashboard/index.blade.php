@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @include('layouts.partials._dashboard-menu')
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <x-widget-list/>

            @if(auth()->user()->hasPosition('platform_owner'))
                <div class="card-add-section justify-content-center py-5"
                     data-jsc="modal#widget-manager">
                    <i class="si-plus-r"></i><span class="title">افزودن</span>
                </div>
            @endif
        </section>
    </div>
@endsection

@if(auth()->user()->hasPosition('platform_owner'))
    @section('modals')
        <x-widget-manager/>
    @endsection
@endif

@section('footer')
    @include('Script::date-picker')
    @include('Script::apexcharts')
@endsection
