@extends('layouts.base')
@section('title', 'نوتیفیکیشن‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['نوتیفیکیشن‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ safe_route('core.eventNotification.add') }}">افزودن</a>
                </div>
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ safe_route('core.mass-notifications.add') }}">ارسال آنی</a>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])

{{--                <div class="col-lg-5 col-sm-2 col-2">
                    <a class="btn-success sm px-5 d-flex me-auto" href="{{ safe_route('core.eventNotification.add') }}">قالب‌های آماده</a>
                </div>--}}
            </div>
            <div class="content">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        {{--Lists--}}
                        @foreach($eventNotifications as $config)
                            @relativeInclude('partials._notification-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $eventNotifications->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
