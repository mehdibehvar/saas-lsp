@extends('layouts.base')
@section('title', 'پاسخنامه '.$answersheet->user->display_name)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.list')=>'پرسشنامه‌ها',
        safe_route('survey.answer.list')=>'لیست پاسخنامه',
        'پاسخنامه '])
    @endcomponent
@endsection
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
                <form action="{{safe_route('survey.answer.update',$answersheet->id)}}" method="post">
                    @csrf
                    @forelse($answersheet->real_answers as $answer)
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                                {{$loop->iteration . ") ".$answer['title']}}
                                @if($answersheet->survey->is_quiz)
                                    - <span
                                        class="{{isset($answer['is_correct']) && $answer['is_correct']? 'text-success': ''}}">{{$answersheet->survey->is_quiz ? "نمره : ".$answer['score']:""}}</span>
                                @endif
                            </h3>
                            @if($answersheet->survey->is_quiz &&
                               $answer['type'] != \App\Modules\Survey\Enums\SurveyItemType::MultipleChoice->value &&
                               $answer['type'] != \App\Modules\Survey\Enums\SurveyItemType::DropdownList->value)
                                <div class="list-col ms">
                                    <div class="input-group primary bg-white">
                                        <span
                                            class="max-w-fit badge-primary-light">{{$answer['corrective_score']??0}}</span>
                                        <input name="items[{{$answer['id']}}]" class="item-score" type="range" min="0"
                                               max="{{$answer['score']}}" step="1"
                                               value="{{$answer['corrective_score']??0}}">
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if(isset($answer['options']) && count($answer['options']))
                            <div class="d-flex flex-column gap-2">
                                @forelse($answer['options'] as $option)
                                    <label
                                        class="{{isset($answer['correct_option_id']) && $answer['correct_option_id'] == $option['id'] ? 'text-success':''}}
                                            {{isset($answer['correct_option_id']) && $answer['correct_option_id'] != $answer['value'] && $option['id'] == $answer['value'] ? 'text-danger':''}}
                                            ">
                                        <input type="radio"
                                               disabled {{$option['id'] == $answer['value'] ? 'checked' : ''}}> {{$option['title']}}
                                        {{isset($answer['correct_option_id']) && $answer['correct_option_id'] == $option['id'] ? '- گزینه صحیح':''}}
                                    </label>
                                @empty
                                @endforelse
                            </div>
                        @else
                            <p class="t-text">{{strlen($answer['value'])==0 ? 'بدون پاسخ':$answer['value']}}</p>
                        @endif
                    @empty
                    @endforelse
                    @if($answersheet->survey->is_quiz)
                        <div class="mt-2">
                            <hr>
                            <div class="textarea">
                                <label for="">توضیحات</label>
                                <textarea style="height:100px" name="notes" class="input p-2" id="" cols="30"
                                          rows="30">{{$answersheet->notes}}</textarea>
                            </div>
                            <div class="d-flex justify-content-between align-content-center align-items-center mt-5">
                                <button type="submit" class="btn btn-primary">
                                    ثبت نمره
                                </button>
                                <span>
                        <i class="si-star-r"></i>
                        نمره
                        <span class="info"><span id="from">{{$answersheet->score}}</span> از <span
                                id="to">{{$answersheet->max_score}}</span>
                        </span>
                                </span>
                            </div>
                        </div>
                    @endif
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
                        <i class="si-list-ordered-r"></i>
                        تعداد سوالات
                        <span class="info">{{$answersheet->survey->items()->count()}}</span>
                    </span>
                        @if($answersheet->survey->is_quiz)
                            <span>
                        <i class="si-star-r"></i>
                        نمره
                        <span class="info"><span id="from">{{$answersheet->score}}</span>از <span
                                id="to">{{$answersheet->max_score}}</span></span>
                    </span>
                            @if(!is_null($answersheet->is_passed))
                                <span>
                        <i class="si-award-r"></i>
                        وضعیت
                        <span
                            class="info {{$answersheet->is_passed ? "text-success":'text-danger'}}">{{$answersheet->status_in_persian}}</span>
                    </span>
                            @endif
                        @endif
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
                            @if(!is_null($answersheet->candidate_scores))
                                @forelse($answersheet->candidate_scores as $candidate)
                                    <label>
                                        <a target="_blank"
                                           href="{{safe_route('survey.candidate.edit',$candidate['id'])}}"><span
                                                class="d-flex align-items-center gap-2 truncate {{ $candidate['is_recommend'] ? 'text-primary fw-600' : 'text-secondary-50' }}"><i
                                                    class="si-link-2-r"></i>{{$candidate['title']}}</span></a>

                                        <small
                                            class="info gap-1 {{ $candidate['is_recommend'] ? 'text-primary' : 'text-secondary-50' }}"><span
                                                class="position-relative top-pos-2">{{$candidate['score']}}</span><i
                                                class="si-star"></i></small>
                                    </label>
                                @empty
                                @endforelse
                            @endif
                        </div>
                    </div>
                </section>
            @endif
        </section>
    </div>
@endsection
@section('footer')
    {{-- @include('Script::quill-editor-multiple') --}}
    <script type="module">
        $(function () {
            let score = @json($answersheet->score);
            $('.item-score').change(function () {
                let score = $(this).val();
                $(this).parent().find('span:first').text(score);
                // currentScore =
            });
        })
    </script>
@endsection
@section('header')
    <style>
        input[type=checkbox]:checked, input[type=radio]:checked {
            background-color: var(--input-theme-focus) !important;
            border-color: var(--input-theme-focus) !important;
        }
    </style>
@endsection
