@extends('layouts.base')
@section('title', 'پاسخنامه '.$answersheet->user->display_name)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
            safe_route('core.quiz.answersheet.list')=>'لیست پاسخنامه',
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
                    @relativeInclude('partials._answer-item', ['answer' => $question->answer])
                    <hr class="line-separator">
                @endforeach

                <h4>تصحیح/ثبت نظر</h4>
                <form action="{{safe_route('core.quiz.answersheet.update',$answersheet->id)}}" method="post"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <label for="">توضیحات تکمیلی شما به دانشجو در خصوص این تمرین</label>
                            <textarea name="note" class="editor"
                                      data-et="{{ $answersheet->getMorphClass() }}" data-ei="{{ $answersheet->id }}"
                                      placeholder="متن سوال">{!! $answersheet->note ?? '' !!}</textarea>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                ثبت نهایی
                                <i class="si-chevrons-left-r"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <section class="sm parent">
            <section>
                <div class="header">
                    <span class="title">پاسخ داده شده</span>
                </div>
                <div class="content">
                    <div class="list inline p-sm">
                        <div class="header">
                            <div class="avatar-info xxl">
                                <img class="avatar ms-2" alt="{{ $answersheet->user->full_name }}"
                                     src="{{ $answersheet->user?->avatar_url ?? Vite::asset('resources/assets/img/gravatar.jpeg') }}">
                            </div>
                            <span class="title lg d-flex flex-column">
                                <span>{{ $answersheet->user->full_name }}</span>
                                @if($answersheet->user->mobile)
                                    <a href="tel:{{ $answersheet->user->mobile }}"
                                       class="subtitle pt-1 fs-16">{{ to_persian($answersheet->user->mobile) }}</a>
                                @else
                                    <a href="tel:{{ $answersheet->user->email }}"
                                       class="subtitle pt-1 fs-16">{{ $answersheet->user->email }}</a>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div class="header">
                    <span class="title">اطلاعات آزمون</span>
                </div>
                <div class="content">
                    <div class="list inline p-sm">
                        <span>
                            <i class="si-list-ordered-r"></i>
                            تعداد سوالات
                            <span class="info">{{$answersheet->quiz->questions->count()}}</span>
                        </span>
                        <span>
                            <i class="si-award-r"></i>
                            وضعیت
                            <span class="info {{$answersheet->status_class}}">{{$answersheet->status_in_persian}}</span>
                        </span>
                        <span class="d-flex justify-content-between">
                            <span>
                                <i class="si-calendar-note-r"></i> تاریخ شروع
                            </span>
                            <span class="d-block info text-secondary">
                                <span class="d-block">{{ nice_date($answersheet->starts_at) }}</span>
                                <span class="d-block">ساعت {{ nice_date($answersheet->starts_at, 'h:i') }}</span>
                            </span>
                        </span>
                        <span class="d-flex justify-content-between">
                            <span>
                                <i class="si-calendar-note-r"></i>                            تاریخ پایان
                            </span>
                            <span class="d-block info text-secondary">
                                <span class="d-block">{{ nice_date($answersheet->ends_at) }}</span>
                                <span class="d-block">ساعت {{ nice_date($answersheet->ends_at, 'h:i') }}</span>
                            </span>
                        </span>
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::ckeditor')
@endsection
