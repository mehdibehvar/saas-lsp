@extends('layouts.base')
@php($title = isset($eventNotificationConfig) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.eventNotification.list') => 'نوتیفیکیشن‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($eventNotificationConfig) ? ('ویرایش ' . $eventNotificationConfig->name) : 'افزودن نوتیفیکیشن‌' }}</span>
                    </div>
                </div>
            </div>

            @relativeInclude('partials._notification-form')
        </section>
    </div>
    <style>
        .card-checked input.hide::after {
            left: 20px;
        }
    </style>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
