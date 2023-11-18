@extends('layouts.base')
@section('title', 'افزودن کاندیدا')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.candidate.list')=>'کاندیداها','افزودن کاندیدا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <v-candidate-form action-form="create"
                          :users='@json($users)'
                          :candidate-type='@json($candidateType)'
        ></v-candidate-form>
    </div>
@endsection
@section('footer')
    {{-- @include('Script::quill-editor-multiple') --}}
    @include('Script::date-picker')
    @include("Script::vue-template")
@endsection
