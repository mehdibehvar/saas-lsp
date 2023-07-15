@extends('layouts.base-simple')
@section('title', \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toPersian() . " " . $survey->title)
@section('header')@endsection
@section('body-class','page-survey')
@section('content')
        <div class="survey-screen">
            <div class="content-parent">
                <div class="content align-items-center text-center active">
                    <div class="header">
                        <span class="title">باتشکر از شما</span>
                        <span class="paragraph">پاسخ های شما ثبت شد. حداکثر تا ساعت 11:50 روز 23 تیر 1402 پس از بررسی نتیجه نهایی در همینجا برای شما در دسترس خواهد بود</span>
                        <span class="paragraph">شما را از طریق ایمیل یا پیامک مطلع خواهیم کرد</span>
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
