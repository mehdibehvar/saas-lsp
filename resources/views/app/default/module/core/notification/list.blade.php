@extends('app.default.layout.base')
@section('title', 'اطلاعیه‌ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['اطلاعیه‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($notificationTemplates as $notificationTemplate)
                            @relativeInclude('partials._notification-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $notificationTemplates->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection
