@extends('layouts.base')
@php($title = request()->routeIs('marketing.campaign.edit') ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('marketing.campaign.list') => 'کمپین', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                @php($tab = request('tab'))
                <div class="item cursor-pointer {{ !$tab || $tab == 'info' ? 'active' : '' }}">
                    <i class="icon si-info-r"></i>
                    <span class="title">اطلاعات کمپین</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'coupon' ? 'active' : '' }}">
                    <i class="icon si-procent-circle-r"></i>
                    <span class="title">تخفیف پیشنهادی</span>
                </div>
                <div class="item cursor-pointer {{ $tab == 'shortlinks' ? 'active' : '' }}">
                    <i class="icon si-link-2-r"></i>
                    <span class="title">لینک‌های کمپین</span>
                </div>
            </div>

            @relativeInclude('partials._basic-form')
            @relativeInclude('partials._coupon-form')
            @relativeInclude('partials._short-links-form')

        </section>
    </div>
@endsection

@push('scripts')
    @include('Script::date-picker')
@endpush

