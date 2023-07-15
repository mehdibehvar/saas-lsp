@extends('layouts.base-simple')
@section('title',$survey->title)
@section('header')@endsection
@section('body-class','page-survey')
@section('content')
    <div id="app">
        <div class="survey-screen">
            <h1>نتیجه آزمون</h1>
            <div class="footer justify-content-center justify-content-md-start">
                <!--Footer Message-->
                <a href="#" class="btn transparent p-0 sm me-auto d-none d-md-flex">
                    <img src="" alt="">
                    ساخته‌شده توسط پرسشنامه سون‌لرن
                </a>
                <!--Footer Message-->
            </div>
        </div>
    </div>
@endsection
