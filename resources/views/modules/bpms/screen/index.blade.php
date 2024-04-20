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
            @relativeInclude('partials._screen-header')
            <div class="board">
                @include('modules.bpms.components._globally-search', ['type' => $workflow->type])
                @foreach($separatedTasks as $separatedTask)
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
    @include('modules.bpms.screen.partials.modal-create-batch-task-excel')
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/workflow-tasks.js') }}"></script>
@endpush
