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
            <div class="row padding-x pt-lg-3 justify-content-center">
                <div class="col-xl-11 col-12">
                    @relativeInclude('partials._quiz-form')
                </div>
                <div class="col-xl-11 col-12 mt-5">
                    @relativeInclude('question.list')
                </div>
            </div>
        </section>
    </div>
@endsection

@section('footer')
@endsection
