@extends('layouts.base')
@section('title', 'فرم بیلدر')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.list')=>'پرسشنامه‌ها','فرم بیلدر'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <section class="parent">
            <v-survey-editor :survey-id='@json($survey->id)'
                             :survey-type='@json(\App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toEnglish())'
                             :survey-item-type='@json($surveyItemType)'
                             :candidates='@json($survey->candidates()->get())'
            ></v-survey-editor>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::init-ckeditor')
    @include('Script::date-picker')
    @include('Script::vue-template')
@endsection
