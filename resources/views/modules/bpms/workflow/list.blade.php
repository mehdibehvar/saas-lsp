@extends('layouts.base')
@section('title', 'فرایند‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['فرایند‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-4 col-lg-4 col-2','input_class' => ''])
                <div class="col-xl-8 col-lg-8 col-10 d-flex">
                    <a href="{{ route('bpms.workflow.add') }}" class="btn-success sm px-5 me-auto">
                        <i class="si-plus-r icon"></i>
                        افزودن
                        <span class="d-none d-sm-inline position-relative end-neg-4">فرایند جدید</span>
                    </a>
                </div>
            </div>
            <div class="content mt-3">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($workflows as $workflow)
                            @relativeInclude('partials._workflow-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $workflows->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
