@extends('front.default.layouts.base-simple')
@section('title', \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toPersian() . " " . $survey->title)
@section('header')@endsection
@section('body-class','page-survey')
@section('content')
    <v-survey-form
        :survey-slug='@json($survey->slug)'
        :survey-item-type='@json($surveyItemType)'
    ></v-survey-form>
@endsection
@section('modals')@endsection
@section('footer')
    @include('FrontScript::vitejs')
@endsection
