@extends('layouts.base')
@php($title = isset($announcement) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.announcement.list') => 'اعلامیه‌ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($announcement) ? ('ویرایش ' . $announcement->name) : 'افزودن اعلامیه‌' }}</span>
                    </div>
                </div>
            </div>

            @relativeInclude('partials._announcement-form')
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection

@section('footer')
    @include('Script::date-picker')
@endsection
