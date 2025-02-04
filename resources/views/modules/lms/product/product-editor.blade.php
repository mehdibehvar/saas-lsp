@extends('layouts.base')
@section('title', 'ادیتور دوره ' . $product->title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list') => 'محصولات', 'ادیتور دوره ' . $product->title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content position-relative">
        @php
            $unique_id = create_unique_id();
        @endphp
        <v-product-editor product-id='@json($product->id)' unique-id="{{ $unique_id }}"></v-product-editor>
    </div>
@endsection

