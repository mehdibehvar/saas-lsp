@extends('layouts.base')
@section('title', 'ادیتور دوره '.$product->title)
@section('content')
    <div class="dash-content position-relative" id="app">
        <v-product-editor
                product-id='@json($product->id)'
        ></v-product-editor>
    </div>
@endsection
@section('footer')
    @include('Script::magic-suggest')
    @include('Script::quill-editor-multiple')
    <script>
        $('.select-js-add').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-items').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
    @include("Script::vitejs")
@endsection
