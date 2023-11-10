@extends('layouts.base')

@section('title', 'پیگیری‌های ')
@php($type = 'sale')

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
                        @relativeInclude('partials._progress')
                        @relativeInclude('partials._stats')
                        <div class="col-12">
                            <div class="line-separator h-fit m-0 p-0 mt-4"
                                 style="--line-separator-border: var(--primary-30)"></div>
                            @relativeInclude('partials._timeline-task-item')
                            @relativeInclude('partials._timeline-task-item', ['mode' => 'minimal'])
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
@endpush
