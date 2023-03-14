@extends('app.default.layout.base-simple')
@section('title', 'ورود به سایت')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxxl-4 col-xl-5 col-lg-6 col-md-9">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <a class="item right active">
                                <div class="text d-flex">
                                    <span class="title">ورود به سایت</span>
                                </div>
                            </a>
                            <a class="item left">
                                <div class="text d-flex">
                                    <span class="title">احراز هویت</span>
                                </div>
                            </a>
                        </div>
                        <form class="content tab-content active ajax-form" action="{{ route('auth.login') }}"
                              method="post" data-jsc="ajax-form" data-after-success="refresh">
                            @csrf
                            <i class="icon si-tablet-r"></i>
                                <h3 class="title"> ورود با رمز عبور </h3>
{{--                            <span class="subtitle"> برای ادامه شماره موبایل خود را وارد کنید. </span>--}}
                            <div class="inputs">
                                <div class="input lg">
                                    <input type="text" name="mobile_email" class="ltr">
                                    <label>شماره موبایل یا ایمیل</label>
                                </div>
                            </div>

                            <div class="inputs">
                                <div class="input lg">
                                    <input type="password" name="password" class="ltr">
                                    <label>رمز عبور</label>
                                </div>
                            </div>

                            <button class="btn-primary w-100">
                                ورود
                                <i class="si-arrow-left-r"></i>
                            </button>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                        </form>
                        <form class="content tab-content ajax-form" action="{{ route('auth.verify-otp') }}"
                              method="post" data-jsc="ajax-form"  data-after-success="refresh">
                            @csrf
                            <input type="hidden" name="mobile_email" value="{{ $_COOKIE['user_mobile_email'] ?? '' }}">
                            <i class="icon si-tablet-r"></i>
{{--                            <h3 class="title">کد تایید را وارد کنید</h3>--}}
{{--                            <span class="subtitle mb-0">کد ۶ رقمی به {{ is_valid_mobile($_COOKIE['user_mobile_email'] ?? '') ? 'موبایل' :'ایمیل'  }} {{ isset($_COOKIE['user_mobile_email']) ? to_persian($_COOKIE['user_mobile_email']) : '' }} ارسال شد.</span>--}}
{{--                            <a href="{{ route('auth.login.form') }}" class="badge-primary-light hoverable mx-auto mb-4">اصلاح {{ is_valid_mobile($_COOKIE['user_mobile_email'] ?? '') ? 'شماره موبایل' : 'ایمیل'}}</a>--}}
                            <div class="inputs">
                                <div class="input lg">
                                    <input type="text" name="otp" class="ltr">
                                    <label>کد احراز هویت</label>
                                </div>
                            </div>

                            <div class="inputs">
                                <div class="input lg">
                                    <input type="password" name="password" class="ltr">
                                    <label>رمز عبور</label>
                                </div>
                            </div>

                            <div class="inputs">
                                <div class="input lg">
                                    <input type="password" name="password_confirmation" class="ltr">
                                    <label>تکرار رمز عبور</label>
                                </div>
                            </div>

                            <button class="btn-primary w-100">
                                ثبت نام
                                <i class="si-arrow-left-r"></i>
                            </button>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    <script>
        $(".item.right").click(function () {
            $('.section-auth').addClass('bg-right').removeClass('bg-left');
        });
        $(".item.left").click(function () {
            $('.section-auth').addClass('bg-left').removeClass('bg-right');
        });
    </script>
@endsection
