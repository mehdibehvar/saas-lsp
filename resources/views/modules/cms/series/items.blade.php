@extends('layouts.base')
@section('title', 'سری ' . $series->title_fa)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.series.list') => 'سری‌های محتوایی', $series->title_fa])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content position-relative">
    <v-product-editor product-id='@json($series->id)'></v-product-editor>
    </div>
@endsection
@section('footer')
    @include('Script::init-ckeditor')
@endsection
