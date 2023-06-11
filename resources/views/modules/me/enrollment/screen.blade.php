@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content flex-column">
        <section class="min-h-fit no-header">
            <div class="header py-0 card-info">
                <a href="" class="item active">
                    <i class="icon si-play-circle"></i>
                    <span class="title">مشاهده</span>
                </a>
                <a href="#" class="item">
                    <i class="icon si-text-block-r text-secondary-50"></i>
                    <span class="title">واژگان</span>
                </a>
                <a href="#" class="item">
                    <i class="icon si-bookmark-r text-secondary-50"></i>
                    <span class="title">بوکمارک‌ها</span>
                </a>
                <a href="#" class="item">
                    <i class="icon si-book-r text-secondary-50"></i>
                    <span class="title">مقالات</span>
                </a>
                <a href="#" class="item">
                    <i class="icon si-star-r text-secondary-50"></i>
                    <span class="title">امتیازات</span>
                </a>
                <a href="#" class="item">
                    <i class="icon si-comment-text-r text-secondary-50"></i>
                    <span class="title">نظرات</span>
                </a>
            </div>
        </section>
        <section class="parent flex-row">
            <section class="parent">
                <section class="gap-0">
                    <div class="header py-0 pe-0 card-info bg-white position-relative">
                        <div class="item active">
                            <span class="title">درس: عنوان درس</span>
                        </div>
                        <div class="item me-auto text-secondary-50">
                            <span class="title">درس ۳ از ۲۴</span>
                        </div>
                        <button type="button" data-jsc="modal#bookmark" class="btn-circle si-bookmark-plus-r"></button>
                    </div>
                    <div class="padding">
                        <div class="padding editor-content">
                            <p>{!! FAKER('comment') !!}</p>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="padding">
                        <div class="padding editor-content">
                            <p>{!! FAKER('comment') !!}</p>
                        </div>
                    </div>
                </section>
                <section>
                    <div class="padding">
                        <div class="padding editor-content">
                            <p>{!! FAKER('comment') !!}</p>
                        </div>
                    </div>
                </section>
                <section class="bg-primary-15 p-2">
                    <button type="button" class="transparent me-auto" data-jsc="ajax-request" data-after-success="append" data-target="#lesson_sections" data-remove=".end-section" data-ajax="{&quot;route&quot;: &quot;http://lsp.mg/hlms/business-strategy/1&quot;,&quot;_token&quot;:&quot;ZyFur0ul2unmi887vr3WmqqJOuHgrCVhByHpnnAz&quot;}">
                        <span data-tooltip="تعریف استراتژی" data-tooltip-uid="hoz1vc2">ادامه</span>
                        <i class="si-arrow-left-r"></i>
                    </button>
                </section>
            </section>
            <section class="md parent sticky-top">
                <section class="section-chapters sticky-top scrollable padding-bottom">
                    <div class="card-info sticky-top bg-white w-100">
                        <div class="item padding-x ms-auto">
                            <i class="icon si-chart-bar"></i>
                            <span class="text">
                                <span class="title">استراتژی کسب و کار</span>
                            </span>
                        </div>
                        @include('Component::progress-circle', ['percent' => rand(1,100)])
                    </div>
                    <div class="accordions hoverable-accordions">
                        <div class="accordion">
                            <div class="label p-4 border-radius-0">
                                <i class="icon si-folder "></i>
                                <span class="text">استراتژی یعنی چه؟</span>
                            </div>
                            <a href="http://lsp.mg/hlms/business-strategy/1" class="active custom-info px-4 border-radius-0">
                                <i class="icon si-chart-bar "></i>
                                <span class="text">تعریف استراتژی</span>
                                <small class="info">
                                    <i class="si-check-circle-r"></i>
                                    <i class="si-check-circle-r"></i>
                                    <i class="si-check-circle-r"></i>
                                    <div></div></small>
                            </a>
                            <a href="http://lsp.mg/hlms/business-strategy/2" class="px-4 border-radius-0">
                                <i class="icon si-chart-bar-r "></i>
                                <span class="text">تعیین استراتژی‌های رقابتی</span>
                            </a>
                            <a href="http://lsp.mg/hlms/business-strategy/3" class="px-4 border-radius-0">
                                <i class="icon si-chart-bar-r "></i>
                                <span class="text">پیاده‌سازی استراتژی‌ها</span>
                            </a>
                        </div>
                        <div class="accordion expanded">
                            <div class="label p-4 border-radius-0">
                                <i class="icon si-folder-r "></i>
                                <span class="text">برنامه ریزی برای اهداف استراتژیک</span>
                            </div>
                            <a href="http://lsp.mg/hlms/business-strategy/4" class="px-4 border-radius-0">
                                <i class="icon si-chart-bar-r "></i>
                                <span class="text">هر چه دلتان بخواهد!.</span>
                            </a>
                            <a href="http://lsp.mg/hlms/business-strategy/5" class="px-4 border-radius-0">
                                <i class="icon si-chart-bar-r "></i>
                                <span class="text">ذره‌ای روزی در خاکی.</span>
                            </a>
                            <a href="http://lsp.mg/hlms/business-strategy/6" class="px-4 border-radius-0">
                                <i class="icon si-chart-bar-r "></i>
                                <span class="text">سه. اواخر بهمن، یک روز.</span>
                            </a>
                        </div>
                    </div>
                </section>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor-mini')
@endsection
