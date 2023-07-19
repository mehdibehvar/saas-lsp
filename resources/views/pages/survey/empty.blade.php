@extends('layouts.base-simple')
@section('title', \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toPersian() . " " . $survey->title)
@section('header')@endsection
@section('body-class','page-survey')
@section('content')
    <div class="survey-screen">
        <div class="content-parent">
            <div class="content align-items-center text-center active">
                <div class="header">
                    <i class="si-check-circle-r text-success icon-lg"></i>
                    <span class="title text-success">باتشکر از شما</span>
                    <span class="paragraph">پاسخ های شما ثبت شد. حداکثر تا ساعت {{$endAtInPersian}} پس از بررسی نتیجه نهایی در همینجا برای شما در دسترس خواهد بود</span>
                        <span class="title sm">شما را از طریق ایمیل یا پیامک مطلع خواهیم کرد</span>
                    </div>
                </div>
            </div>
            <div class="footer justify-content-center justify-content-md-start">
                <!--Footer Message-->
                <a href="#" class="btn transparent p-0 sm me-auto d-none d-md-flex">
                    <img src="" alt="">
                    ساخته‌شده توسط پرسشنامه سون‌لرن
                </a>
                <!--Footer Message-->
            </div>
        </div>

@endsection
