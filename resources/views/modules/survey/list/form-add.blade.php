@extends('layouts.base')
@section('title', 'افزودن پرسشنامه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.list')=>'پرسشنامه‌ها','افزودن پرسشنامه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-comment-2-question"></i>
                    <div class="text">
                        <span class="title">افزودن پرسشنامه</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="{{route("survey.create")}}">
                @csrf
                @php($uniqueId = create_unique_id())
                <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        @include("modules.survey.list.partials._errors")
                        <div class="row flex-column">

                            <div class="row align-items-center">
                                <input type="hidden" name="type"
                                       value="{{\App\Modules\Survey\Enums\SurveyType::getQueryString(request('type'))}}">
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>عنوان</label>
                                        <input type="text" name="title">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group ltr">
                                        <label>slug</label>
                                        <input type="text" name="slug">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <textarea name="content" class="mini-editor"
                                              data-unique_id="{{ $uniqueId }}"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                @isset($candidates)
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <label>کاندیدا</label>
                                            <select name="candidates[]" multiple class="select2">
                                                <option></option>
                                                @foreach($candidates as $candidate)
                                                    <option
                                                        value="{{ $candidate->id }}">{{$candidate->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endisset
                                @if(request('type') == \App\Modules\Survey\Enums\SurveyType::Quiz->toEnglish())
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>درصد قبولی آزمون</label>
                                            <input type="number" name="quiz_success_percent">
                                        </div>
                                    </div>
<!--                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>حداکثر زمان پاسخدهی (دقیقه)</label>
                                            <input type="number" name="max_answer_time">
                                        </div>
                                    </div>-->
                                @elseif(request('type') == \App\Modules\Survey\Enums\SurveyType::SmartForm->toEnglish())
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>تعداد پیشنهادات</label>
                                            <input type="number" name="max_recommendations">
                                        </div>
                                    </div>
                                @endif
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>آدرس بنر (سایز استاندارد لطفا)</label>
                                        <input type="text" name="banner" id="banner_file" class="ltr">
                                        <a class="btn si-export-r" href="https://7learn.com/uploader/"
                                           target="_blank"></a>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>فعال در بازه زمانی</label>
                                        <input type="text" name="starts_at" class="datepicker-start ltr">
                                        <label class="min-w-fit">تا</label>
                                        <input type="text" name="ends_at" class="datepicker-end ltr">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>تاخیر در نمایش (دقیقه)</label>
                                        <input type="number" name="result_display_delay">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>وضعیت</label>
                                        <select name="status">
                                            @foreach(\App\Modules\Survey\Enums\SurveyStatus::cases() as $surveyStatus)
                                                <option
                                                    value="{{ $surveyStatus->value }}">{{ $surveyStatus->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>نحوه نمایش</label>
                                        <select name="show_type">
                                            @foreach(\App\Modules\Survey\Enums\SurveyShowType::cases() as $surveyShowType)
                                                <option
                                                    value="{{ $surveyShowType->value }}">{{ $surveyShowType->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input-group">
                                        <label>فعال برای نقش های خاص</label>
                                        <select name="allowed_roles[]" id="" class="select2" multiple>
                                            <option></option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-12">
                                    <label>
                                        <input type="hidden" name="required_login" value="0"/>
                                        <input class="switch" type="checkbox"
                                               value="1"
                                               name="required_login">
                                        لاگین کاربر ضروری است
                                    </label>
                                </div>
                                <div class="col-lg-4 col-12">
                                    <label>
                                        <input type="hidden" name="is_one_time_submission" value="0"/>
                                        <input class="switch" type="checkbox"
                                               value="1"
                                               name="is_one_time_submission" checked>
                                        فقط یکبار پاسخدهی به ازای هر کاربر
                                    </label>
                                </div>
                                @if(request('type') == \App\Modules\Survey\Enums\SurveyType::Quiz->toEnglish())
                                    <div class="col-lg-4 col-12">
                                        <label>
                                            <input type="hidden" name="auto_correct" value="0"/>
                                            <input class="switch" type="checkbox"
                                                   value="1"
                                                   name="auto_correct">
                                            تصحیح خودکار
                                        </label>
                                    </div>
                                @endif
                            </div>
                            <div class="mt-4 row align-items-center">
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
