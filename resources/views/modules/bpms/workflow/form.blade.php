@extends('layouts.base')
@php($title = isset($workflow) ? 'ویرایش فرایند' : 'افزودن فرایند')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('bpms.workflow.list') => 'فرایند‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <section data-jsc="tabs">
            @php($tab = request('tab'))
            @relativeInclude('partials._workflow-header')
            @relativeInclude('partials.info._index')
            @relativeInclude('partials.variable._index')
            @relativeInclude('partials.state._index')
            @relativeInclude('partials.distribution-plan._index')
            @relativeInclude('partials.prepared-messages._index')
            @relativeInclude('partials.failure-reason._index')
            @relativeInclude('partials.landing._index')
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
@push('scripts')
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms/bpms-form.js')}}" type="module"></script>
@endpush
@section('footer')
@include('Script::vue-template')
@endsection
