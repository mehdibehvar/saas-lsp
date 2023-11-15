@extends('layouts.base')
@section('title', 'ویرایش محصول')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('shop.product.list')=>'محصولات','ویرایش محصول'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <v-shop-product-form action-form="update"
                             :statuses='@json($statuses)'
                             :product-id='@json($product->id)'
                             :storage-api-key='@json($storageApiKey)'
        ></v-shop-product-form>
    </div>
@endsection
@section('footer')
    {{-- @include('Script::quill-editor-multiple') --}}
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    <script type="module">

        $('.select-js-add-voice').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100 sm'
        });
    </script>
    @include("Script::vue-template")
@endsection
