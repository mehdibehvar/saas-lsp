@extends('layouts.base')
@section('title', 'جزییات دوره')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('hlms.course.list') => 'دوره ها', 'جزییات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">جزییات دوره</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
