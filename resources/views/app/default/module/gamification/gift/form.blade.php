@extends('app.default.layout.base')
@section('title', 'افزودن هدیه')
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($gamificationGift) ? route('gamification.gift.update', $gamificationGift->id) :route('gamification.gift.store') }}">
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
                    @isset($gamificationGift)
                        <a href="#" class="btn btn-outline-danger sm" data-jsc="modal#action-modal"
                           data-modal='{"action":"{{ route('gamification.gift.delete', $gamificationGift->id) }}","header":"حذف هدیه","message":"آیا قصد دارید این هدیه را حذف کنید؟","btn":"حذف"}'>
                            حذف هدیه</a>
                    @endisset
                    <a href="{{ route('gamification.gift.list') }}" class="btn btn-outline-secondary sm ms-3">بازگشت</a>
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
    @include('AppComponent::action-modal')
@endsection
