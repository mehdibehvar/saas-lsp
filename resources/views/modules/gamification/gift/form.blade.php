@extends('layouts.base')
@php($title = isset($gift) ? ('ویرایش '.$gift->name_fa) : 'افزودن هدیه')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('gamification.gift.list') => 'هدایا', $title])
    @endcomponent
@endsection
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($gift) ? safe_route('gamification.gift.update', $gift->id) :route('gamification.gift.store') }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-gift-r"></i>
                    <div class="text">
                        <span class="title">اطلاعات پایه</span>
                    </div>
                </a>
                {{--               <a class="item" href="#">
                                   <i class="icon si-processor"></i>
                                   <div class="text">
                                       <span class="title">شرایط اختصاص هدیه به کاربران</span>
                                   </div>
                               </a>--}}
                <div class="me-auto">
                    @isset($gift)
                        <a href="#" class="btn btn-outline-danger sm ms-3" data-jsc="modal#action-modal"
                           data-modal='{"action":"{{ safe_route('gamification.gift.delete', $gift->id) }}","header":"حذف هدیه","message":"آیا قصد دارید این هدیه را حذف کنید؟","btn":"حذف"}'>
                            حذف هدیه</a>
                    @endisset
                </div>
            </div>
            @relativeInclude('partials._basic-form')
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
