@extends('layouts.base')
@php($title = isset($accountingDocument) ? 'ویرایش سند' : 'افزودن سند')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('accounting.document.list') => 'سندهای حسابداری', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">اطلاعات سند</span>
                    </div>
                </a>
            </div>
            @relativeInclude('partials.basic-form')
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
    <style>
        button[disabled=disabled] {
            opacity: 0.6;
        }
        span.select2 {
            min-width: 100%;
        }
    </style>
@endsection
