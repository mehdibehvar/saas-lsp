@extends('layouts.base')
@section('title', 'آزمون ساز')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آزمون ساز'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>

            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مدیریت سوالات {{ $title }}</span>
                    </div>
                </div>
            </div>

            @relativeInclude('partials._quiz-form')

        </section>
    </div>
@endsection

@section('footer')
@endsection
