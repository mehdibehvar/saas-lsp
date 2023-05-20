@extends('layouts.base')
@section('title', 'آیکون ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آیکون ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-xxl-2 col-lg-4 col-5 me-auto">
                    <a data-jsc="modal#action-modal" class="btn-success sm px-5 float-start"
                       data-modal='{"action":"{{ route('platform.icon.fetch') }}","header":"واکشی مجدد","message":"آیا اطمینان دارید؟","btn":"واکشی"}'>
                        واکشی آیکن‌ها
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="card-grid-icons padding position-relative mb-0">
                    @foreach($icons as $icon)
                        @relativeInclude('partials._icon-item')
                    @endforeach
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $icons->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
