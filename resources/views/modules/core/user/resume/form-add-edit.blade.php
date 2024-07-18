@extends('layouts.base')
@section('title', 'رزومه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.user.list') => 'کاربران', 'رزومه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">رزومه {{ $user->real_name }}</span>
                    </div>
                </div>
            </div>
            @php($uniqueId = create_unique_id())
            <form class="content padding ajax-form" method="post" action="{{ safe_route('core.user.resume.save', $user->id) }}"
                data-jsc="ajax-form" data-after-success="refresh" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row flex-column">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div id="app">
                                        <v-uploader
                                            uploader-text="آپلود تصویر"
                                            :simple-uploader="true"
                                            collection-name="avatar"
                                            entity-type="{{ $user->getMorphClass() }}"
                                            entity-id="{{ $user->id }}">
                                        </v-uploader>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="full_name" value="{{ $resume->full_name ?? '' }}">
                                        <label>نام و نام خانوادگی</label>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="position" value="{{ $resume->position ?? '' }}">
                                        <label>پوزیشن شغلی</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                            </div>

                            <div class="line-separator">
                                اطلاعات تماس
                            </div>

                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="mobile">شماره موبایل</label>
                                        <input type="text" name="mobile" class="ltr"
                                            value="{{ $resume->mobile ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="landline_number">شماره ثابت</label>
                                        <input type="text" name="landline_number" class="ltr"
                                            value="{{ $resume->landline_number ?? '' }}" autocomplete="off">
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="email">ایمیل</label>
                                        <input type="text" name="email" class="ltr"
                                            value="{{ $resume->email ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="input textarea">
                                        <label for="address">آدرس</label>
                                        <textarea name="address">{{ $resume->address ?? '' }}</textarea>
                                    </div>
                                </div>

                            </div>

                            <div class="line-separator">
                                شبکه اجتماعی
                            </div>
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="whatsapp">واتس اپ</label>
                                        <input type="text" name="whatsapp" class="ltr"
                                            value="{{ $resume->whatsapp ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="telegram">تلگرام</label>
                                        <input type="text" name="telegram" class="ltr"
                                            value="{{ $resume->telegram ?? '' }}" autocomplete="off">
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="github">گیت هاب</label>
                                        <input type="text" name="github" class="ltr"
                                            value="{{ $resume->github ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="dribble">دریبل</label>
                                        <input type="text" name="dribble" class="ltr"
                                            value="{{ $resume->dribble ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="gitlab">گیت لب</label>
                                        <input type="text" name="gitlab" class="ltr"
                                            value="{{ $resume->gitlab ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="linkedin">لینکدین</label>
                                        <input type="text" name="linkedin" class="ltr"
                                            value="{{ $resume->linkedin ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="x">ایکس</label>
                                        <input type="text" name="x" class="ltr"
                                            value="{{ $resume->x ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="instagram">اینستاگرام</label>
                                        <input type="text" name="instagram" class="ltr"
                                            value="{{ $resume->instagram ?? '' }}" autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="website">وب سایت شخصی</label>
                                        <input type="text" name="website" class="ltr"
                                            value="{{ $resume->website ?? '' }}" autocomplete="off">
                                    </div>
                                </div>
                            </div>


                            <div class="line-separator">
                                معرفی کوتاه
                            </div>

                            <div class="row align-items-center">
                                <div class="col-md-12">
                                   <textarea class="text-editor" name="short_description"
                                             placeholder="معرفی کوتاه را وارد کنید">{!! $resume->short_description ?? '' !!}</textarea>
                                </div>
                            </div>

                            <div class="line-separator">
                                توضیحات کامل
                            </div>

                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <textarea name="description" class="editor"
                                              @isset($resume)
                                                  data-et="{{ $resume->getMorphClass() }}" data-ei="{{ $resume->id }}"
                                              @else
                                                  data-unique_id="{{ $uniqueId }}"
                                              @endisset
                                    >{!! $resume->description ?? '' !!}</textarea>
                                </div>

                            </div>


                            <div class="line-separator">
                                تجربه ها
                            </div>

                            <div class="line-separator">
                                زبان های خارجه
                            </div>

                            <div class="line-separator">
                                تحصیلات
                            </div>

                            <div class="line-separator">
                                مدارک
                            </div>

                            <div class="line-separator">
                                نمونه کارها
                            </div>

                            <div class="line-separator">
                                تدریس
                            </div>

                        </div>


                        <div class="ajax-response mt-4"></div>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::vue-template')
    @include('Script::date-picker')
    @include('Script::ckeditor')
@endsection
