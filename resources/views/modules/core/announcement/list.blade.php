@extends('layouts.base')
@section('title', 'اعلامیه‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['اعلامیه‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ safe_route('core.announcement.add') }}">افزودن</a>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($announcements as $announcement)
                            @relativeInclude('partials._announcement-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $announcements->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
