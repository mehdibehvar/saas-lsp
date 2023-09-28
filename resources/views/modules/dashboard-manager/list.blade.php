@extends('layouts.base')
@section('title', 'داشبورد')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مدیریت داشبورد ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row d-flex">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2','input_class' => 'start'])
                <div class="col-lg-9 col-sm-11 col-10 d-flex">
                    <div class="me-auto">
                        <a href="{{ route('dashboard.manager.add') }}" class="btn-success sm px-5">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                </div>
            </div>
            <div class="content mt-3">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($dashboards as $dashboard)
                            @relativeInclude('partials._dashboard-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $dashboards->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
