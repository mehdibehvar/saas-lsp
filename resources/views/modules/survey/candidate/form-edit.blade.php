@extends('layouts.base')
@section('title', 'ویرایش کاندیدا')
@section('content')
    <div class="dash-content" id="app">
        <v-candidate-form action-form="update"
                          :users='@json($users)'
                          :candidate='@json($candidate)'
                          :candidate-type='@json($candidateType)'
                          :selected-entity='@json($selectedEntity)'
        ></v-candidate-form>
    </div>
@endsection
@section('footer')
    @include('Script::quill-editor-multiple')
    @include('Script::date-picker')
    @include("Script::vitejs")
@endsection
