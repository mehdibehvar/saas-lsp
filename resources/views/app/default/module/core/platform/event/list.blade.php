@extends('app.default.layout.base')
@section('title', 'رویدادها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['رویدادها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('platform.event.list') }}" class="item active">
                    <i class="icon si-fire-r"></i>
                    <div class="text">
                        <span class="title">رویدادها</span>
                    </div>
                </a>
                @include('AppComponent::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m pb-4 align-items-center">
                    <div class="col-lg-2 col-sm-3 col-6">
                        <button type="submit" class="btn btn-success" data-jsc="modal#action-modal"
                                data-modal='{"action":"{{ route('platform.event.fetch') }}","backurl":"{{ route('platform.event.list') }}","header":"واکشی مجدد","message":"آیا قصد دارید رویداد ها را بروزرسانی کنید؟","btn":"واکشی مجدد"}'>
                            <i class="si-repeat-r"></i>
                            <span>واکشی مجدد</span>
                        </button>
                    </div>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($events as $event)
                            @relativeInclude('partials._event-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $events->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection
