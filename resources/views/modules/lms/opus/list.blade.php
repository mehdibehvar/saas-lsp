@extends('layouts.base')
@section('title', 'آثار')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آثار'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row flex-column-reverse flex-md-row">
                <div class="col-md-8 d-none d-md-inline filter-content">
                    <form class="row g-1" action="{{ request()->url() }}" method="get">
                        <div class="col-sm-4">
                            <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                                value="{{ request()->get('s') }}">
                        </div>
                        <div class="col-sm-3 col-5">
                            <select id="product_search" name="pi" class="select2-standard" data-class="sm"
                                data-ajax_url="{{ safe_route('getAvailableForPurchase') }}" placeholder="انتخاب دوره">
                            </select>
                        </div>
                        <div class="col-2 d-flex justify-content-md-start justify-content-end">
                            <button class="sm si-filter-2"></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="content padding-x">
                @foreach ($opuses as $opus)
                    @relativeInclude('partials._opus-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $opuses->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')

@endsection
