@extends('layouts.base')
@section('title', 'بوکمارک‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['بوکمارک‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content flex-column p-stable">
        <section class="transparent">
            @relativeInclude('partials.menu')

            <div class="header row d-flex">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($bookmarks as $bookmark)
                    @relativeInclude('partials._bookmark-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $bookmarks->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
