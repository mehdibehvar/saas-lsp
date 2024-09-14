@extends('layouts.base-simple')
@section('title', 'نتیجه ' . $survey->title)
@section('header')@endsection
@section('body-class', 'page-survey')
@section('content')
    <div>
        <v-survey-result :survey-slug='@json($slug)'></v-survey-result>
    </div>
@endsection
@section('footer')
@endsection
