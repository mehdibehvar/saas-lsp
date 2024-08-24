@extends('layouts.base')
@section('title', 'استخراج اکسل')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [safe_route('bpms.workflow.list', ) => 'فرآیندها', 'استخراج اکسل ('.$workflow->name_fa.')'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
{{--                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])--}}

                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="#" class="btn-success sm w-100 float-start" data-jsc="modal#export-task-info">
                        <i class="si-file-download icon"></i>
                        خروجی جدید
                    </a>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($workflowExports as $workflowExport)
                    @relativeInclude('partials._workflow-export-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $workflowExports->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    @relativeInclude('partials._modal-export-task-info')
@endsection
@section('footer')
    @include('Script::update-live-form')
    @include('Script::date-picker')
@endsection
