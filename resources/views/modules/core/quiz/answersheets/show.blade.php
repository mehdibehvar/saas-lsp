@extends('layouts.base')
@section('title', 'پاسخنامه '.$answersheet->user->display_name)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
            route('core.quiz.answersheet.list')=>'لیست پاسخنامه',
            'پاسخنامه '
        ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <div class="text">
                        <span class="title">{{ 'پاسخنامه ('.$answersheet->quiz->entity->product->title . ' > ' .$answersheet->quiz->entity->title.')'}}</span>
                    </div>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($answersheet->quiz->questions as $index => $question)
                    @php($answer = $answersheet->answers->where('question_id', $question->id)->first())
                    @relativeInclude('partials._answer-item', ['answer' => $answer])
                    <hr class="line-separator">
                @endforeach

                <h4>تصحیح/ثبت نظر</h4>
                <form action="{{route('core.quiz.answersheet.update',$answersheet->id)}}" method="post"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <div class="justify-content-between align-items-baseline">
                        <div class="mt-2">
                            <div class="textarea">
                                <label for="">توضیحات</label>
                                <textarea style="height:100px" name="note" class="input p-2" id="" cols="30"
                                          rows="30">{{$answersheet->note}}</textarea>
                            </div>
                            <div class="col-6">
                                <label for="">نمره</label>
                                <input name="point" type="number" class="input" value="{{$answersheet->score ?? $answersheet->answers->sum('point')}}">
                            </div>
                            <div class="col-6 mt-5">
                                <button type="submit" class="btn btn-primary">
                                    ثبت
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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
                            <i class="si-user"></i>
                            کاربر پاسخ دهنده
                            <span class="info">{{$answersheet->user->full_name}}</span>
                        </span>
                        <span>
                            <i class="si-list-ordered-r"></i>
                            تعداد سوالات
                            <span class="info">{{$answersheet->quiz->questions->count()}}</span>
                        </span>
                        <span>
                            <i class="si-award-r"></i>
                            وضعیت
                            <span class="info {{$answersheet->status->toClass()}}">{{$answersheet->status->toPersian()}}</span>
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
        </section>
    </div>
@endsection
