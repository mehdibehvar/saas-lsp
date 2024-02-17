@extends('layouts.base')
@php($title = isset($notificationMessage) ? "ویرایش {$notificationMessage->name}" : 'افزودن ارسال آنی')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.eventNotification.list') => 'نوتیفیکیشن‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <div class="content w-100">
            @relativeInclude('partials.section-form')

            @if($massNotifications->count() > 0)
                @relativeInclude('partials.notification-list')
            @endif
        </div>
    </div>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script src="{{ Vite::asset('resources/assets/js/pages/mass-notification-form.js') }}" type="module"></script>
@endpush
