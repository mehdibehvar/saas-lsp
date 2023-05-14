@extends('layouts.base')
@section('title', 'افزودن پرسشنامه')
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
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        @include("modules.survey.list.partials._errors")
                        <div class="row flex-column">

                            <div class="row align-items-center">
                                @if(request('type') == \App\Modules\Survey\Enums\SurveyType::Quiz->toEnglish())
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>درصد قبولی</label>
                                            <input type="number" name="quiz_success_percent">
                                        </div>
                                    </div>
                                    <div class="col-xl-5">
                                        <div class="input-group">
                                            <label>حداکثر زمان پاسخدهی</label>
                                            <input type="number" name="max_answer_time">
                                            <label class="min-w-fit">دقیقه</label>
                                        </div>
                                    </div>
                                @elseif(request('type') == \App\Modules\Survey\Enums\SurveyType::SmartForm->toEnglish())
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>تعداد پیشنهادات</label>
                                            <input type="number" name="max_recommendations">
                                        </div>
                                    </div>
                                    <div class="col-xl-8">
                                        <div class="input-group">
                                            <label>تعداد کاندید های قابل انتخاب توسط کاربر</label>
                                            <input type="number" name="max_selected_candidates">
                                        </div>
                                    </div>
                                    <div class="col-xl-5">
                                        <div class="input-group">
                                            <label>تاخیر در نمایش کاندیدا</label>
                                            <input type="number" name="delay_show_candidate">
                                            <label class="min-w-fit">ساعت</label>
                                        </div>
                                    </div>
                                @endif

                                <input type="hidden" name="type"
                                       value="{{\App\Modules\Survey\Enums\SurveyType::getQueryString(request('type'))}}">
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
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
                                    <div class="editor" name="content"></div>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                @isset($candidates)
                                    <div class="col-lg-12">
                                        <div class="input-group">
                                            <label>کاندیدا</label>
                                            <select name="candidates[]" class="select-js-candidate">
                                                @foreach($candidates as $candidate)
                                                    <option
                                                        value="{{ $candidate->id }}">{{$candidate->title}}</option>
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
                                                    value="{{ $surveyShowType->value }}">{{ $surveyShowType->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>آدرس بنر (سایز استاندارد لطفا)</label>
                                        <input type="text" name="banner" id="banner_file" class="ltr">
                                        <a class="btn si-export-r" href="https://7learn.com/uploader/"
                                           target="_blank"></a>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>فعال برای نقش‌های</label>
                                        <select name="allowed_roles[]" id="" class="select-js-candidate" multiple>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name_en }}">{{ $role->name_en }}</option>
                                            @endforeach
                                        </select>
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
                                        <label>فعال در بازه زمانی</label>
                                        <input type="text" name="starts_at" class="datepicker ltr">
                                        <label class="min-w-fit">تا</label>
                                        <input type="text" name="ends_at" class="datepicker ltr">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 row align-items-center">
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                                </div>
                            </div>
                            <div class="ajax-response mt-4"></div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::quill-editor-multiple')
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    <script>
        $('.select-js-candidate').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
