@extends('layouts.base-simple')
@section('title', \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toPersian() . " " . $survey->title)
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
    @include("Script::vitejs")
@endsection
