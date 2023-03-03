@extends('app.default.layout.base')
@section('title', 'پاسخنامه '.FAKER('full_name'))
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <div class="text">
                        <span
                            class="title">{{ 'پاسخنامه '.$answersheet->user->display_name.' برای '.\App\Modules\Survey\Enums\SurveyType::tryFrom($answersheet->survey->type)->toPersian() ." ". $answersheet->survey->title}}</span>
                    </div>
                </div>
            </div>
            <div class="content padding-x">
                @forelse($answersheet->answers as $answer)
                    <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                        {{$loop->iteration . ") ".$answer['title']}} {{$answersheet->survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->value ? "- نمره : ".$answer['score']:""}}
                    </h3>
                    <p class="t-text">{!! $answer['value'] !!}</p>
                @empty
                @endforelse
<!--                <div class="d-flex flex-column gap-2">
                    <label>
                        <input type="radio"> فرانت‌اند
                    </label>
                    <label>
                        <input type="radio"> بک‌اند
                    </label>
                    <label>
                        <input type="radio"> طراحی رابط کاربری
                    </label>
                </div>-->
            </div>
        </section>
        <section class="sm parent">
            <section>
                <div class="header">
                    <span class="title">اطلاعات آزمون</span>
                </div>
                <div class="content">
                    <div class="list inline p-sm">
                    <span>
                        <i class="si-list-ordered-r"></i>
                        تعداد سوالات
                        <span class="info">{{ PERSIAN_NUMBER(rand(1,50)) }}</span>
                    </span>
                        <span>
                        <i class="si-star-r"></i>
                        نمره
                        <span class="info">{{ PERSIAN_NUMBER(rand(1,50)).' از '.PERSIAN_NUMBER(100) }}</span>
                    </span>
                        <span>
                        <i class="si-calendar-note-r"></i> تاریخ شروع
                        <span class="info">{{ FAKER('date') }}</span>
                    </span>
                        <span>
                        <i class="si-calendar-note-r"></i>
                        تاریخ پایان
                        <span class="info">{{ FAKER('date') }}</span>
                    </span>
                    </div>
                </div>
            </section>
            <section>
                <div class="header">
                    <span class="title">کاندیداهای پیشنهادی :</span>
                </div>
                <div class="content">
                    <div class="list hoverable-list p-xs inline t-sm" style="max-height: 250px;">
                        @for($i=0;$i<=rand(3,6);$i++)
                            <label>
                                <span
                                    class="d-flex align-items-center gap-2 truncate {{ $i<=2 ? 'text-primary fw-600' : 'text-secondary-50' }}"><i
                                        class="{{FAKER('course_icon')}}"></i>{{ FAKER('course') }}</span>
                                <small class="info gap-1 {{ $i<=2 ? 'text-primary' : 'text-secondary-50' }}"><span
                                        class="position-relative top-pos-2">{{ PERSIAN_NUMBER(rand(40,200)) }}</span><i
                                        class="si-star"></i></small>
                            </label>
                        @endfor
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
@endsection
