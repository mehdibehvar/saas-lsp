@extends('layouts.base')
@php($title = isset($notificationMessage) ? "ویرایش {$notificationMessage->name}" : 'افزودن ارسال آنی')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.notificationMessage.list') => 'نوتیفیکیشن‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content w-100"
              data-jsc="ajax-form" action="{{ route('core.notification-instant.send') }}">
            @csrf

            <section data-jsc="tabs">
                <div class="header p-0 card-info sticky-header">
                    <div class="header p-0 card-info sticky-header">
                        <div class="item messages cursor-pointer active">
                            <i class="icon si-file-text-r"></i>
                            <span class="title">محتوای اطلاعیه</span>
                        </div>
                        <div class="item send-to cursor-pointer">
                            <i class="icon si-user-check-r"></i>
                            <span class="title">ارسال به</span>
                        </div>
                        <div class="item except cursor-pointer">
                            <i class="icon si-user-cross-r"></i>
                            <span class="title">به جز</span>
                        </div>
                        <div class="item timing cursor-pointer">
                            <i class="icon si-time-r"></i>
                            <span class="title">زمان بندی و روش ارسال</span>
                        </div>
                        <div class="item test cursor-pointer">
                            <i class="icon si-question-r"></i>
                            <span class="title">تست</span>
                        </div>
                    </div>
                </div>
                {{--Steps--}}
                @relativeInclude('partials.message-form')
                @relativeInclude('partials.send-to-form')
                @relativeInclude('partials.except-form')
                @relativeInclude('partials.timing-form')
                @relativeInclude('partials.test-form')
            </section>

            @if($notifications->count() > 0)
                @relativeInclude('partials.notification-list')
            @endif

        </form>
    </div>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script src="{{ Vite::asset('resources/assets/js/pages/notification-instant-form.js') }}" type="module"></script>
@endpush
