@extends('app.default.layout.base')
@section('title', 'ادیتور دوره '.FAKER('course'))
@section('content')
    <div class="dash-content position-relative" id="app">
        <v-product-editor product-id='@json($product->id)'></v-product-editor>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._product-editor-modal-add-chapter')
    @relativeInclude('partials._product-editor-modal-add-head')
    @relativeInclude('partials._product-editor-modal-attachments')
    @relativeInclude('partials._product-editor-modal-delete-chapter')
    @relativeInclude('partials._product-editor-modal-edit-chapter')
    @relativeInclude('partials._product-editor-modal-edit-video')
    @relativeInclude('partials._product-editor-modal-kata')
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    @include('AppScript::quill-editor-multiple')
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
    @include("AppScript::vitejs")
@endsection
