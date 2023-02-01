@extends('app.default.layout.base')
@section('title', 'ویرایش پرسشنامه')
@section('content')
    <div class="dash-content">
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
                    <div class="row justify-content-center">
                        <div class="col-lg-10 padding-y">
                            @include("app.default.module.survey.list.partials._errors")
                            <div class="row">
                                @if($survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->toInt())
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>درصد قبولی</label>
                                            <input type="number" name="quiz_success_percent"
                                                   value="{{$survey->quiz_success_percent}}">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-xl-4">
                                        <div class="input-group">
                                            <label>تعداد پیشنهادات</label>
                                            <input type="number" name="max_recommendations"
                                                   value="{{$survey->max_recommendations}}">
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
                                        <select name="allowed_roles[]" id="" class="select-js-can-management-tasks">
                                            @foreach($roles as $role)
                                                <option
                                                    {{ in_array($role->name_en, $survey->allowed_roles) ? 'selected' : ''}} value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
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
            <div class="line-separator mx-4 mb-0" style="border-bottom-color: var(--primary-30);">
                سوالات پرسشنامه
            </div>
            <span
                class="fs-15 fw-300 mx-4 mb-4 text-secondary-85">نوع سوال مورد نظر را از ستون سمت راست انتخاب کنید</span>
            <section class="parent flex-row">
                <section class="md h-fit sticky-top bg-transparent">
                    <div class="content bg-transparent">
                        <div class="row" style="--bs-gutter-x: 12px !important;gap: 12px 0 !important;">
                            <div class="col-12">
                                <button class="w-100 justify-content-start" style="--border: white"
                                        data-jsc="modal#form-add-text">
                                    <i class="square me-neg-8 si-laptop-r" style="background: #89b9f5"></i>
                                    صفحه خوش‌آمد گویی
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                                    متنی پاسخ کوتاه
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-chart-bar-r" style="background: #90f589"></i>
                                    متنی پاسخ بلند
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-list-unordered-2-r" style="background: #eef589"></i>
                                    چند‌گزینه‌ای
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-image-3-r" style="background: #f5bf89"></i>
                                    چند‌گزینه‌ای تصویری
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-list-ordered-r" style="background: #f58989"></i>
                                    گروه سوال
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-email-r" style="background: #f589bf"></i>
                                    لیست کشویی
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-hashtag-r" style="background: #8d89f5"></i>
                                    عدد
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-align-horizontally-r" style="background: #89d5f5"></i>
                                    طیفی
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-at-r" style="background: #89f5bf"></i>
                                    ایمیل
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-star-r" style="background: #f5e789"></i>
                                    درجه‌بندی
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-paperclip-r" style="background: #f5af89"></i>
                                    لینک/وب‌سایت
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-line-height-2-r" style="background: #9789f5"></i>
                                    اولویت‌دهی
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-align-right-2-r" style="background: #e789f5"></i>
                                    متن بدون پاسخ
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-import-2-r" style="background: #f589af"></i>
                                    آپلود فایل
                                </button>
                            </div>
                            <div class="col-12">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-credit-card-r" style="background: #89c8f5"></i>
                                    پرداخت
                                </button>
                            </div>
                            <div class="col-12">
                                <button class="w-100 justify-content-start" style="--border: white">
                                    <i class="square me-neg-8 si-laptop-r" style="background: #c1f589"></i>
                                    صفحه تشکر
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                                        <span class="position-relative top-pos-2 me-1">۱</span>
                                    </button>
                                    <span class="title">نام کوچک شما</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-chart-bar-r" style="background: #89f5e1"></i>
                                        <span class="position-relative top-pos-2 me-1">۲</span>
                                    </button>
                                    <span class="title">نام خانوادگی</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-list-unordered-2-r"
                                           style="background: #eef589"></i>
                                        <span class="position-relative top-pos-2 me-1">۳</span>
                                    </button>
                                    <span class="title">نام کسب و کاری که در آن فعال هستید را وارد نمایید</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-image-3-r" style="background: #f5bf89"></i>
                                        <span class="position-relative top-pos-2 me-1">۴</span>
                                    </button>
                                    <span class="title">در کدام یک از تیم های  مشغول به کار هستید؟</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-hashtag-r" style="background: #8d89f5"></i>
                                        <span class="position-relative top-pos-2 me-1">۵</span>
                                    </button>
                                    <span
                                        class="title">در حال حاضر در چقدر حس و حالت خوبه؟ یه امتیاز حسی از ۱ تا ۱۰ بده</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-align-horizontally-r"
                                           style="background: #89d5f5"></i>
                                        <span class="position-relative top-pos-2 me-1">۶</span>
                                    </button>
                                    <span class="title">اگر غول چراغ جادو الان ظاهر شه و به شما بگه فقط و فقط یک دغدغه از وضعیت کاری شما در  رو برای همیشه رفع میکنه، اون یک چیز چیه؟</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-at-r" style="background: #89f5bf"></i>
                                        <span class="position-relative top-pos-2 me-1">۷</span>
                                    </button>
                                    <span
                                        class="title">نام ۲ نفر از افرادی که در  خیلی قبولشون داری رو برامون بنویس</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-star-r" style="background: #f5e789"></i>
                                        <span class="position-relative top-pos-2 me-1">۸</span>
                                    </button>
                                    <span class="title">چند درصد با جمله زیر موافقید</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-email-r" style="background: #f589bf"></i>
                                        <span class="position-relative top-pos-2 me-1">۹</span>
                                    </button>
                                    <span class="title">چه مسائلی خارج از تیم شما هست که در عملکرد درست تیمتان اختلال ایجاد می کنه؟</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-at-r" style="background: #89f5bf"></i>
                                        <span class="position-relative top-pos-2 me-1">۱۰</span>
                                    </button>
                                    <span class="title">فکر می کنی تا چه زمانی در  ماندگار باشی؟</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="list-row sm">
                            <div class="content hover-action">
                                <div class="scrollable">
                                    <button class="justify-content-start ms-4" style="--border: white">
                                        <i class="square me-neg-8 si-align-right-2-r" style="background: #e789f5"></i>
                                        <span class="position-relative top-pos-2 me-1">۱۱</span>
                                    </button>
                                    <span class="title">اگر یک چیز باعث بشه که شما تیم  رو ترک کنید یا استعفا بدید، اون یک چیز چی هست؟</span>
                                </div>

                                <button class="ha-show btn sm" data-jsc="modal#add-calculation">محاسبات</button>
                                <button class="ha-show btn sm me-2" data-jsc="modal#add-condition">شرط</button>
                                <div class="ha-show row-icon btn-circle sm si-more-vert dropdown left"
                                     data-jsc="dropdown">
                                    <div class="menu">
                                        <a href="/">تکرار</a>
                                        <a data-jsc="modal#delete-question">حذف</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </section>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add-calculation')
    @relativeInclude('partials._modal-add-condition')
    @relativeInclude('partials._modal-delete-question')
    @relativeInclude('partials._modal-form-add-text')
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')
    <script>
        $('.select-js-question').magicSuggest({
            placeholder: 'سوالات ...',
            cls: 'select-js w-100 sm',
            allowFreeEntries: false,
            maxSelection: 1
        });
    </script>
@endsection
