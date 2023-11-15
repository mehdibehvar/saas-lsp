@extends('layouts.base')
@section('title', 'ادیتور دوره '.$product->title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list')=>'محصولات','ادیتور دوره '.$product->title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content position-relative" id="app">
        <v-product-editor
                product-id='@json($product->id)'
        ></v-product-editor>
    </div>
@endsection
@section('footer')
    {{-- @include('Script::quill-editor-multiple') --}}
    @include("Script::vue-template")
@endsection
