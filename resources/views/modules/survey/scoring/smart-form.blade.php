@extends('layouts.base')
@section('title', 'امتیازدهی کاندیدای '.$survey->title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['امتیازدهی کاندیدا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-star"></i>
                    <div class="text">
                        <span class="title">{{ 'امتیازدهی کاندیدای '.$survey->title }}</span>
                    </div>
                </div>
            </div>
            <div class="content">
                @forelse($survey->itemsByCandidate()->get() as $item)
                    @relativeInclude('partials._smart-form-item',$item)
                @empty
                @endforelse
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('Script::tooltip')
@endsection
