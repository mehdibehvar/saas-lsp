@extends('layouts.base')
@section('title', 'کمپین ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کمپین ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <v-loading></v-loading>
        <section>
            <div class="header row d-flex">
                @include('Component::search-box', [
                    'parent_class' => 'col-lg-3 col-sm-1 col-2',
                    'input_class' => 'start',
                ])
                <div class="col-lg-9 col-sm-11 col-10 d-flex">
                    <div class="me-auto">
                        <a href="{{ safe_route('marketing.campaign.add') }}" class="btn-success sm px-5">
                            <i class="si-plus-r"></i>
                            افزودن کمپین
                        </a>
                    </div>
                </div>
            </div>
            <div class="content mt-3">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach ($campaigns as $campaign)
                            @relativeInclude('partials._campaign-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $campaigns->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection


@section('footer')
    <script src="{{ Vite::asset('resources/assets/js/pages/campaign-list.js') }}" type="module"></script>
@endsection
