@extends('layouts.base')

@section('title', 'پیگیری‌های ' . $workflow->type->toPersian())

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های ' . $workflow->type->toPersian()])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable" style="height: calc(100vh - var(--navbar-height));">
        <section class="parent h-100">
            @relativeInclude('partials._screen-header')
            <div class="board">
                @include('modules.bpms.components._globally-search', ['type' => $workflow->type])
                @foreach ($separatedTasks as $separatedTask)
                    @relativeInclude('partials._board-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @include('modules.bpms.components._modal-create-task')
    @include('modules.bpms.components._modal-task-details')
    @include('modules.bpms.screen.partials._modal-generate-social-link')
@endsection
@push('scripts')
    @include('Script::date-picker')
    @include('Script::bpms-select2')
    @relativeInclude('partials._screen-scripts')
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms-workflow-screen.js') }}" type="module"></script>
    <script src="{{ Vite::asset('resources/assets/js/pages/bpms-task-modal.js') }}" type="module"></script>
@endpush
