@extends('layouts.base')
@section('title', 'آموزش سازمانی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مدیریت سازمان‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ safe_route('app.organization.add') }}">افزودن</a>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($organizations as $organization)
                    @relativeInclude('partials._organization-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $organizations->appends(request()->all())->links('Component::pagination') }}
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
@endsection
