@extends('app.default.layout.base')
@section('title', 'پاسخنامه '.$answersheet->user->display_name)
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <div class="text">
                        <span
                            class="title">{{ 'پاسخنامه '.$answersheet->user->display_name.' برای '.$answersheet->survey->type_in_persian ." ". $answersheet->survey->title}}</span>
                    </div>
                </div>
            </div>
            <div class="content padding-x">
                @forelse($answersheet->real_answers as $answer)
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                            {{$loop->iteration . ") ".$answer['title']}} {{$answersheet->survey->is_quiz ? "- نمره : ".$answer['score']:""}}
                        </h3>
                        @if($answersheet->survey->is_quiz)
                            <div class="list-col ms">
                                <div class="input-group primary bg-white">
                                    <span class="max-w-fit badge-primary-light">5</span>
                                    <input name="items[]" class="item-score" type="range" min="0" max="10" step="1"
                                           value="5">
                                </div>
                            </div>
                        @endif
                    </div>
                    @if(isset($answer['options']) && count($answer['options']))
                        <div class="d-flex flex-column gap-2">
                            @forelse($answer['options'] as $option)
                                <label>
                                    <input type="radio"
                                           disabled {{$option['id'] == $answer['value'] ? 'checked' : ''}}> {{$option['title']}}
                                </label>
                            @empty
                            @endforelse
                        </div>
                    @else
                        <p class="t-text">{{strlen($answer['value'])==0 ? 'بدون پاسخ':$answer['value']}}</p>
                    @endif
                @empty
                @endforelse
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
                        <span class="info">{{$answersheet->survey->items()->count()}}</span>
                    </span>
                        @if($answersheet->survey->is_quiz)
                            <span>
                        <i class="si-star-r"></i>
                        نمره
                        <span class="info">{{ PERSIAN_NUMBER(rand(1,50)).' از '.PERSIAN_NUMBER(100) }}</span>
                            @endif
                    </span>
                            <span>
                        <i class="si-calendar-note-r"></i> تاریخ شروع
                        <span dir="ltr" class="info">{{$answersheet?->starts_at_in_persian}}</span>
                    </span>
                            <span>
                        <i class="si-calendar-note-r"></i>
                        تاریخ پایان
                        <span dir="ltr" class="info">{{$answersheet?->ends_at_in_persian}}</span>
                    </span>
                    </div>
                </div>
            </section>
            @if($answersheet->survey->is_smart_form)
                <section>
                    <div class="header">
                        <span class="title">کاندیداهای پیشنهادی :</span>
                    </div>
                    <div class="content">
                        <div class="list hoverable-list p-xs inline t-sm" style="max-height: 250px;">
                            @forelse($answersheet->candidate_scores as $candidate)
                                <label>
                                    <a target="_blank" href="{{route('survey.candidate.edit',$candidate['id'])}}"><span
                                            class="d-flex align-items-center gap-2 truncate {{ $candidate['is_recommend'] ? 'text-primary fw-600' : 'text-secondary-50' }}"><i
                                                class="si-link-2-r"></i>{{$candidate['title']}}</span></a>

                                    <small
                                        class="info gap-1 {{ $candidate['is_recommend'] ? 'text-primary' : 'text-secondary-50' }}"><span
                                            class="position-relative top-pos-2">{{$candidate['score']}}</span><i
                                            class="si-star"></i></small>
                                </label>
                            @empty
                            @endforelse
                        </div>
                    </div>
                </section>
            @endif
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
@endsection
