@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.product.list')=>'محصولات','افزودن محصول'])
    @endcomponent
@endsection
@section('content')
@php
    $unique_id = create_unique_id();
@endphp
    <div class="dash-content" id="app">
        <v-shop-product-form action-form="create"
                             :statuses='@json($statuses)'
                              unique-id="{{$unique_id}}"
        ></v-shop-product-form>
    </div>
@endsection
@section('footer')
    @include("Component::global-variables")
    @include('Script::init-ckeditor')
    @include('Script::date-picker')
    @include("Script::vue-template")
    @include("Script::ziggy")
@endsection
