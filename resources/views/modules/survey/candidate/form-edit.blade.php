@extends('layouts.base')
@section('title', 'ویرایش کاندیدا')
@section('content')
    <div class="dash-content" id="app">
        <v-candidate-form action-form="update"
                          :users='@json($users)'
                          :candidate='@json($candidate)'
        ></v-candidate-form>
    </div>
@endsection
@section('footer')
    @include('Script::quill-editor-multiple')
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    <script>

        $('.select-js-add-voice').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100 sm'
        });
    </script>
    @include("Script::vitejs")
@endsection
