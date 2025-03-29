@extends('layouts.base')

@section('body-class', 'page-crm-manual-task-distribution')
@section('title', 'توزیع دستی تسک')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [
            route('dashboard') => 'داشبورد',
             route('bpms.workflow.screen', $workflow->id) => $workflow->name_fa,
             'توزیع دستی تسک'
        ])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent flex-row">
            <section>
                @relativeInclude('partials.messages')
                <div class="header p-0 card-info sticky-header">
                    <span class="item active">
                        <span class="title fw-700">
                            <span class="d-flex gap-1">توزیع <span class="d-none d-sm-flex">دستی تسک</span></span>
                            <span class="xs badge-primary bg-primary-50 rounded me-2"
                                  style="color: var(--primary) !important;" id="tr-count">22</span>
                        </span>
                    </span>
                    <div class="item py-0 me-auto">
                        <input id="tr-search-input" class="sm" type="text" placeholder="جستجو در لیست...">
                    </div>
                </div>
                <div class="content" style="height: calc(100vh - 65px - var(--navbar-height)) !important" data-simplebar data-simplebar-direction="rtl">
                    <div class="table-responsive">
                        <table class="striped primary header-sm" id="task-table">
                            @relativeInclude('partials.table-header')
                            <tbody>
                            @foreach($tWaitingForDispatch as $task)
                                @relativeInclude('partials.row-item')
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row row-fix-m">
                        <div class="col-12 pt-4">
                            {{ $tWaitingForDispatch->appends(request()->all())->links('Component::pagination') }}
                        </div>
                    </div>
                </div>
            </section>
            @relativeInclude('partials.sidebar')
        </section>
    </div>

    <div id="section-sticky-tabs" class="fixed-bottom d-lg-none">
        <div class="row justify-content-end">
            <div class="col-md-3 col-sm-5">
                <button class="drawer-section-btn btn-primary w-100">
                    توزیع تسک‌ها
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>

@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@push('scripts')
    @include('Script::date-picker')
@endpush
