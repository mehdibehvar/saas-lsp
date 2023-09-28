@extends('layouts.base')
@section('title', 'افزودن کاندیدا')
@section('content')
    <div class="dash-content" id="app">
        <v-candidate-form action-form="create"
                          :users='@json($users)'
                          :candidate-type='@json($candidateType)'
        ></v-candidate-form>
    </div>
@endsection
@section('footer')
    @include('Script::quill-editor-multiple')
    @include('Script::date-picker')
    @include("Script::vitejs")
@endsection
