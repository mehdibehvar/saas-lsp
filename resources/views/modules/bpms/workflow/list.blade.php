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
            <div class="header justify-content-between">
                @include('Component::search-box', ['parent_class' => 'col-xl-2-5 col-lg-4 col-2','input_class' => ''])
                <div class="col-xl-9 col-lg-8 col-10 d-flex">
                    <a href="{{ safe_route('bpms.workflow.add') }}" class="btn-success sm me-auto">
                        <i class="si-plus-r icon"></i>
                        افزودن
                        <span class="d-none d-sm-inline position-relative end-neg-4">فرایند جدید</span>
                    </a>
                </div>
            </div>
            <div class="content mt-3 mb-5">
                @foreach($workflows as $workflow)
                    @relativeInclude('partials._workflow-item')
                @endforeach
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
    @relativeInclude('partials.partials._modal-embed')
@endsection
@push('scripts')
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms/bpms-embed-modal.js') }}" type="module"></script>
    @include('Script::date-picker')
@endpush
