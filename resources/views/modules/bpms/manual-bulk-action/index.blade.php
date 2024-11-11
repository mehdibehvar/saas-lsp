@extends('layouts.base')
@section('title', 'استخراج اکسل')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [safe_route('bpms.workflow.list', ) => 'فرآیندها', 'حذف، انتقال و خروجی گرفتن تسک های ('.$workflow->name_fa.')'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 me-auto d-sm-inline filter-content">
                    <a href="#" class="btn-success sm w-100 float-start" data-jsc="modal#action-task">
                        <i class="si-wrench icon"></i>
                        حذف و انتقال تسک‌ها
                    </a>
                </div>
                <div class="col-xl-2 d-sm-inline filter-content">
                    <a href="#" class="btn-success sm w-100 float-start" data-jsc="modal#export-task-info">
                        <i class="si-file-download icon"></i>
                        خروجی جدید
                    </a>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($manualBulkActions as $manualBulkAction)
                    @relativeInclude('partials._manual-bulk-action-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $manualBulkActions->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    @relativeInclude('partials._modal-export-task-info')
    @relativeInclude('partials._modal-action-task')
@endsection
@section('footer')
    @include('Script::update-live-form')
    @include('Script::date-picker')
@endsection
