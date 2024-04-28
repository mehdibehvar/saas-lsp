@extends('layouts.base')
@php($title = isset($badge) ? ('ویرایش '.$badge->name_fa) : 'افزودن نشان')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('gamification.badge.list') => 'نشان‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($badge) ? safe_route('gamification.badge.update', $badge->id) :route('gamification.badge.store') }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">اطلاعات پایه</span>
                    </div>
                </a>
                <a class="item" href="#">
                    <i class="icon si-processor"></i>
                    <div class="text">
                        <span class="title">شرایط اختصاص نشان به کاربران</span>
                    </div>
                </a>
                <div class="me-auto">
                    @isset($badge)
                        <a href="#" class="btn btn-outline-danger sm" data-jsc="modal#action-modal"
                           data-modal='{"action":"{{ safe_route('gamification.badge.delete', $badge->id) }}","header":"حذف نشان","message":"آیا قصد دارید این نشان را حذف کنید؟","btn":"حذف"}'>
                            حذف نشان</a>
                    @endisset
                    <a href="{{ safe_route('gamification.badge.list') }}"
                       class="btn btn-outline-secondary sm ms-3">بازگشت</a>
                </div>
            </div>
            @relativeInclude('partials._basic-form')
            @relativeInclude('partials._assignment-conditions-form')
        </section>
    </form>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
