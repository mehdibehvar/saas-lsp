@extends('layouts.base')

@section('title', 'پیگیری‌های '.$workflow->type->toPersian())

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '.$workflow->type->toPersian()])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable" style="height: calc(100vh - var(--navbar-height));">
        <section class="parent h-100">
            @relativeInclude('screen-partials._screen-header')
            <div class="board">
                @include('modules.bpms.components._globally-search', ['type' => $workflow->type])
                @foreach($separatedTasks as $separatedTask)
                    @relativeInclude('screen-partials._board-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @include('modules.bpms.workflow.screen-partials._modal-create-task')
    @include('modules.bpms.workflow.screen-partials._modal-task-details')
    @include('modules.bpms.workflow.screen-partials._modal-generate-social-link')
@endsection

@push('scripts')
    @include('Script::date-picker')
    @relativeInclude('screen-partials._screen-scripts')
    <script src="{{ asset('js/pages/bpms-workflow-screen.js') }}"></script>
@endpush
