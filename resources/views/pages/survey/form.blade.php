@extends('layouts.base-simple')
@section('title', $survey->title)
@section('header')@endsection
@section('body-class','page-survey')
@section('content')
    <div id="app">
        <v-survey-form
            :survey-slug='@json($survey->slug)'
            :survey-item-type='@json($surveyItemType)'
        ></v-survey-form>
    </div>

@endsection
@section('footer')
    <script src="{{ Vite::asset('resources/assets/js/validations.js') }}" type="module"></script>
    @include("Script::vue-template")
@endsection
