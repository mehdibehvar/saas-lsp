@extends('layouts.base')
@section('title', 'ویرایش محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.product.list') => 'محصولات', 'ویرایش محصول'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <v-shop-product-form action-form="update"
                             :product-id='@json($product->id)'
                             :statuses='@json($statuses)'
                             entity-type="{{ $product->getMorphClass() }}"
                             entity-id="{{ $product->id }}"
        ></v-shop-product-form>
    </div>
@endsection
@section('footer')
    @include('Component::global-variables')
    @include('Script::init-ckeditor')
    @include('Script::date-picker')
    @include('Script::ziggy')
@endsection
