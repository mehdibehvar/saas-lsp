@extends('layouts.base')
@section('title', 'ویرایش مسیر شغلی')
@section('content')

    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title"></span>
                    </div>
                </div>
            </div>
            <div class="line-separator p-5 pt-0">
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('api.lms.career-path.add-or-update-attachment', $careerPath->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                {{--                                <input type="hidden" name="type" value="voice">--}}
                                <input type="hidden" name="type" value="text">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="user_id"
                                               value="">
                                        <label>user id</label>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="attachment_id"
                                               value="">
                                        <label>attachment id</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <input type="text" name="content">

                                    <label>
                                        یادداشت
                                    </label>

                                </div>

                                {{--                                <div class="col-md-3">--}}
                                {{--                                    <label class="btn sm w-100 position-relative">--}}
                                {{--                                        <i class="si-image-download"></i>--}}
                                {{--                                        انتخاب فایل PDF--}}
                                {{--                                        <input type="file" name="content" id="catalogue_url" class="d-none">--}}
                                {{--                                    </label>--}}
                                {{--                                </div>--}}

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">آپلود کاتالوگ
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>


            <form class="content padding ajax-form" method="post"
                  action="{{ route('api.lms.career-path.add-or-update-attachment', $careerPath->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <input type="hidden" name="type" value="voice">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="user_id"
                                               value="">
                                        <label>user id</label>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="attachment_id"
                                               value="">
                                        <label>attachment id</label>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        انتخاب فایل PDF
                                        <input type="file" name="content" id="catalogue_url" class="d-none">
                                    </label>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">آپلود کاتالوگ
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>

        </section>
    </div>
@endsection
