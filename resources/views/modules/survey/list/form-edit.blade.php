@extends('layouts.base')
@section('title', 'ویرایش پرسشنامه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.list')=>'پرسشنامه‌ها','ویرایش پرسشنامه'])
    @endcomponent
@endsection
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
                                    <textarea class="mini-editor"
                                              data-et="{{ $survey->getMorphClass() }}" data-ei="{{ $survey->id }}"
                                              name="content">{!! $survey->content !!}</textarea>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                @isset($candidates)
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <label>کاندیدا</label>
                                            <select multiple name="candidates[]" class="select2">
                                                @foreach($candidates as $candidate)
                                                    <option value="{{ $candidate->id }}"
                                                            @if(in_array($candidate->id, $survey->candidates->pluck('id')->all())) selected="selected" @endif
                                                    >{{$candidate->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endisset
                                @if($survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->toInt())
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>درصد قبولی آزمون</label>
                                            <input type="number" name="quiz_success_percent"
                                                   value="{{$survey->quiz_success_percent}}">
                                        </div>
                                    </div>
<!--                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>حداکثر زمان پاسخدهی (دقیقه)</label>
                                            <input type="number" name="max_answer_time"
                                                   value="{{$survey->max_answer_time}}">
                                        </div>
                                    </div>-->
                                @elseif($survey->type == \App\Modules\Survey\Enums\SurveyType::SmartForm->toInt())
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>تعداد پیشنهادات</label>
                                            <input type="number" name="max_recommendations"
                                                   value="{{$survey->max_recommendations}}">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>آدرس بنر (سایز استاندارد لطفا)</label>
                                        <input value="{{$survey->banner}}" type="text" name="banner" id="banner_file"
                                               class="ltr">
                                        <a class="btn si-export-r" href="https://7learn.com/uploader/"
                                           target="_blank"></a>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>فعال در بازه زمانی</label>
                                        <input value="{{$survey->starts_at->format('Y-m-d H:i:s')}}" type="text"
                                               name="starts_at"
                                               class="datepicker-start ltr">
                                        <label class="min-w-fit">تا</label>
                                        <input value="{{$survey->ends_at->format('Y-m-d H:i:s')}}" type="text" name="ends_at"
                                               class="datepicker-end ltr">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>تاخیر در نمایش (دقیقه)</label>
                                        <input type="number" name="result_display_delay"
                                               value="{{$survey->result_display_delay}}">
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
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>فعال برای نقش های خاص</label>
                                        <select name="allowed_roles[]" id="" multiple class="select2">
                                            @foreach($roles as $role)
                                                <option
                                                    {{ in_array($role->name_en, is_null($survey->allowed_roles)?[]:$survey->allowed_roles) ? 'selected' : ''}} value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-12">
                                    <label>
                                        <input type="hidden" name="required_login" value="0"/>
                                        <input class="switch" type="checkbox"
                                               value="1"
                                               name="required_login" {{ isset($survey) && $survey->required_login ? 'checked' : '' }}>
                                        لاگین کاربر ضروری است
                                    </label>
                                </div>
                                <div class="col-lg-4 col-12">
                                    <label>
                                        <input type="hidden" name="is_one_time_submission" value="0"/>
                                        <input class="switch" type="checkbox"
                                               value="1"
                                               name="is_one_time_submission" {{ isset($survey) && $survey->is_one_time_submission ? 'checked' : '' }}>
                                        فقط یکبار پاسخدهی به ازای هر کاربر
                                    </label>
                                </div>
                                @if($survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->toInt())
                                    <div class="col-lg-4 col-12">
                                        <label>
                                            <input type="hidden" name="auto_correct" value="0"/>
                                            <input class="switch" type="checkbox"
                                                   value="1"
                                                   name="auto_correct" {{ isset($survey) && $survey->auto_correct ? 'checked' : '' }}>
                                            تصحیح خودکار
                                        </label>
                                    </div>
                                @endif
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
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
    @include('Script::ckeditor-mini')
    @include('Script::date-picker')
@endsection
