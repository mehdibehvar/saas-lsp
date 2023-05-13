@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('content')

    <div class="row">
        <div class="col-md-12">
            <form class="content padding ajax-form" method="post"
                  action="http://127.0.0.1:8080/api/v1/lms/career-path/{{ $careerPath->id }}/add-attachment"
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

                                <input type="hidden" name="type" value="text">
                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="user_id">
                                        <label>کاربر</label>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input">
                                        <textarea name="content"></textarea>
                                        <label>متن</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">اضافه کردن متن
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>

        <div class="col-md-12">

            <form class="content padding ajax-form" method="post"
                  action="http://127.0.0.1:8080/api/v1/lms/career-path/{{ $careerPath->id }}/add-attachment"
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
                                        <input type="text" name="user_id">
                                        <label>کاربر</label>
                                    </div>
                                </div>


                                <div class="col-md-3">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        کاتالوگ (سایز استاندارد لطفا)
                                        <input type="file" name="content" class="d-none">
                                    </label>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn-primary px-5 w-100 sm">اضافه کردن متن
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </form>
        </div>

    </div>
@endsection
