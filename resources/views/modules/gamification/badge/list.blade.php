@extends('layouts.base')
@section('title', 'نشان‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['نشان‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ safe_route('gamification.badge.add') }}">افزودن</a>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($badges as $badge)
                    @relativeInclude('partials._badge-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $badges->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

