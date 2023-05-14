@extends('layouts.base')
@section('title', 'ویرایش پرسشنامه')
@section('content')
    <div class="dash-content" id="app">
        <section class="parent">
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <i class="icon si-comment-2-question"></i>
                        <div class="text">
                            <span class="title">ویرایش پرسشنامه</span>
                        </div>
                    </div>
                </div>
                <form class="content padding ajax-form" method="post" action="{{route('survey.update',$survey->id)}}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $survey->id }}">
                    <input type="hidden" name="type" value="{{$survey->type}}">
                    <div class="row justify-content-center">
                        <div class="col-lg-10 padding-y">
                            @include("modules.survey.list.partials._errors")
                            <div class="row">
                                @if($survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->toInt())
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>درصد قبولی</label>
                                            <input type="number" name="quiz_success_percent"
                                                   value="{{$survey->quiz_success_percent}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-5">
                                        <div class="input-group">
                                            <label>حداکثر زمان پاسخدهی</label>
                                            <input type="number" name="max_answer_time"
                                                   value="{{$survey->max_answer_time}}">
                                            <label class="min-w-fit">دقیقه</label>
                                        </div>
                                    </div>
                                @elseif($survey->type == \App\Modules\Survey\Enums\SurveyType::SmartForm->toInt())
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>تعداد پیشنهادات</label>
                                            <input type="number" name="max_recommendations"
                                                   value="{{$survey->max_recommendations}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-8">
                                        <div class="input-group">
                                            <label>تعداد کاندید های قابل انتخاب توسط کاربر</label>
                                            <input type="number" name="max_selected_candidates"
                                                   value="{{$survey->max_selected_candidates}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>تاخیر در نمایش کاندیدا</label>
                                            <input type="number" name="delay_show_candidate"
                                                   value="{{$survey->delay_show_candidate}}">
                                            <label class="min-w-fit">ساعت</label>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>عنوان</label>
                                        <input type="text" name="title" value="{{$survey->title}}">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group ltr">
                                        <label>slug</label>
                                        <input type="text" name="slug" value="{{$survey->slug}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="editor" name="content">{!! $survey->content !!}</div>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                @isset($candidates)
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <label>کاندیدا</label>
                                            {{--TODO:fix magic select--}}
                                            <select multiple name="candidates[]" class="select-js-candidate">
                                                @foreach($candidates as $candidate)
                                                    <option value="{{ $candidate->id }}"
                                                            @if(in_array($candidate->id, $survey->candidates->pluck('id')->all())) selected="selected" @endif
                                                    >{{$candidate->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endisset
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>نحوه نمایش</label>
                                        <select name="show_type">
                                            @foreach(\App\Modules\Survey\Enums\SurveyShowType::cases() as $surveyShowType)
                                                <option
                                                    @if($surveyShowType->value == $survey->show_type) selected="selected"
                                                    @endif
                                                    value="{{ $surveyShowType->value }}">{{ $surveyShowType->toPersian() }}</option>
                                            @endforeach
                                        </select></div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>آدرس بنر (سایز استاندارد لطفا)</label>
                                        <input value="{{$survey->banner}}" type="text" name="banner" id="banner_file"
                                               class="ltr">
                                        <a class="btn si-export-r" href="https://7learn.com/uploader/"
                                           target="_blank"></a>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>فعال برای نقش‌های</label>
                                        <select name="allowed_roles[]" id="" multiple class="select-js-candidate">
                                            @foreach($roles as $role)
                                                <option
                                                    {{ in_array($role->name_en, is_null($survey->allowed_roles)?[]:$survey->allowed_roles) ? 'selected' : ''}} value="{{ $role->name_en }}">{{ $role->name_en }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>وضعیت</label>
                                        <select name="status">
                                            @foreach(\App\Modules\Survey\Enums\SurveyStatus::cases() as $surveyStatus)
                                                <option @if($surveyStatus->value == $survey->status) selected="selected"
                                                        @endif
                                                        value="{{ $surveyStatus->value }}">{{ $surveyStatus->toPersian() }}</option>
                                            @endforeach
                                        </select></div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>فعال در بازه زمانی</label>
                                        <input value="{{$survey->starts_at->format('Y-m-d')}}" type="text"
                                               name="starts_at"
                                               class="datepicker ltr">
                                        <label class="min-w-fit">تا</label>
                                        <input value="{{$survey->ends_at->format('Y-m-d')}}" type="text" name="ends_at"
                                               class="datepicker ltr">
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                                </div>
                                <div class="ajax-response mt-4"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
            <v-survey-editor :survey-id='@json($survey->id)'
                             :survey-type='@json(\App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toEnglish())'
                             :survey-item-type='@json($surveyItemType)'
                             :candidates='@json($survey->candidates()->get())'
            ></v-survey-editor>
        </section>
    </div>
@endsection
@section('modals')
    <!--@relativeInclude('partials._modal-add-calculation')-->
    <!--@relativeInclude('partials._modal-add-condition')-->
    @relativeInclude('partials._modal-delete-question')
    @relativeInclude('partials._modal-form-add-text')
@endsection
@section('footer')
    @include('Script::quill-editor-multiple')
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    @include('Script::vitejs')
    <script>
        $('.select-js-question').magicSuggest({
            placeholder: 'سوالات ...',
            cls: 'select-js w-100 sm',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-candidate').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
