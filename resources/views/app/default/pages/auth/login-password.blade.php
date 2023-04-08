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
                                    <span class="title">ثبت نام</span>
                                </div>
                            </a>
                        </div>
                        <form class="content tab-content active ajax-form" action="{{ route('auth.login') }}"
                              method="post" data-jsc="ajax-form" data-after-success="refresh">
                            @csrf
                            <i class="icon si-tablet-r"></i>
                            <input type="hidden" name="auth_method" value="PasswordBased">
                            <h3 class="title"> ورود با رمز عبور </h3>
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
                        <form class="content tab-content ajax-form" action="{{ route('auth.register') }}"
                              method="post" data-jsc="ajax-form" data-after-success="refresh">
                            @csrf
                            <input type="hidden" name="auth_method" value="PasswordBased">
                            <input type="hidden" name="backurl" value="{{ route('auth.verify-form') }}">
                            <i class="icon si-tablet-r"></i>
                            <div class="inputs">
                                <div class="input lg">
                                    <input type="text" name="mobile_email" class="ltr">
                                    <label>موبایل یا ایمیل</label>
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
