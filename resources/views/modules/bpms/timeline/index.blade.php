@extends('layouts.base')

@section('title', 'پیگیری‌های ')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'پیگیری‌های '])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="px-0">
                @relativeInclude('partials._timeline-header')
                <div class="content bg-primary-13 padding">
                    @include('modules.bpms.components._globally-search', ['type' => $type, 'position' => 'right'])
                    <div class="row align-items-center g-2">
                        <div class="all-progress">
                            @relativeInclude('partials._timeline-progress')
                        </div>
                        @relativeInclude('partials._timeline-stats')
                        <div class="col-12">
                            <div class="line-separator h-fit m-0 p-0 mt-4"
                                 style="--line-separator-border: var(--primary-30)"></div>
                            @foreach($tasks as $task)
                                @relativeInclude('partials._timeline-task-item', ['mode' => $loop->first ? 'normal' : 'minimal'])
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @include('modules.bpms.components._modal-task-details')
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/workflow-tasks.js') }}"></script>
@endpush
