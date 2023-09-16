@extends('layouts.base-simple')
@section('title', 'تایید حساب کاربری')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <a class="item left active">
                                <div class="text d-flex">
                                    <span class="title">تایید حساب کاربری</span>
                                </div>
                            </a>
                        </div>
                        <div class="content pt-4 tab-content active">

                            <div class="card">
                                <div class="card-body">
                                    <p class="text-warning">کاربر گرامی جهت استفاده از خدمات باید اطلاعات حساب کاربری خود را تایید کنید.</p>

                                    @php($verificationFields = get_verification_fields())
                                    @if(in_array('mobile', $verificationFields))
                                        <div class="verify-mobile mb-3">
                                            <form action="{{ route('auth.mobile.update') }}" method="post" class="mt-3"
                                                  data-jsc="ajax-form" data-after-success="closure" data-fn="inputUpdate">
                                                @csrf
                                                <div class="input-group">
                                                    <label for="mobile">تایید موبایل</label>
                                                    @if(!$user->mobileVerified())
                                                        <button type="button" class="btn input-edit"><i class="si-edit"></i></button>
                                                    @endif
                                                    <input id="mobile" type="text" name="input" style="background-color: #fff !important;"
                                                           disabled value="{{ $user->mobile }}" class="ltr">
                                                    @if($user->mobileVerified())
                                                        <span class="btn text-success fw-700"><i class="si-check-r"></i></span>
                                                    @else
                                                        <button type="button" class="btn" data-jsc="ajax-request" data-after-failed="failedSentToken"
                                                                data-after-success="closure" data-fn="afterSentToken" data-before-send="addInputValue"
                                                                data-ajax='{"route":"{{ route('verification.send.code') }}","auth_method":"OtpBased"}'>
                                                            <span>ارسال کد</span>
                                                        </button>
                                                        <button type="submit" class="btn d-none">ذخیره</button>
                                                    @endif
                                                </div>
                                            </form>
                                            @if(!$user->mobileVerified())
                                                <form action="{{ route('verification.fields.verify') }}" class="verify mt-3 d-none"
                                                      method="post" data-jsc="ajax-form" data-after-success="closure" data-fn="verifyAction">
                                                    @csrf

                                                    <div class="d-flex flex-column" style="gap: calc(var(--base-gutter));">
                                                        <input type="hidden" name="auth_method" value="OtpBased">
                                                        <input type="hidden" name="input" value="{{ $user->mobile }}">

                                                        @relativeInclude('partials._verify-opt-section', ['userLogin' => $user->mobile])
                                                        <button class="btn-primary w-100"><span>تایید</span><i class="si-arrow-left-r"></i></button>
                                                        <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request" data-after-failed="failedSentToken"
                                                                data-after-success="closure" data-fn="resendVerificationCode" data-before-send="addInputValue"
                                                                data-ajax='{"route":"{{ route('verification.send.code') }}","auth_method":"OtpBased"}'>
                                                            <span>ارسال مجدد (</span>
                                                            <span class="text-danger-80" data-start="120" data-jsc="countdown">120</span>
                                                            <span>ثانیه</span>
                                                            <span>)</span>
                                                        </button>
                                                    </div>

                                                </form>
                                            @endif
                                        </div>
                                    @endif

                                    @if(in_array('email', $verificationFields))
                                        <div class="verify-email">
                                            <form action="{{ route('auth.email.update') }}" method="post" class="mt-3"
                                                  data-jsc="ajax-form" data-after-success="closure" data-fn="inputUpdate">
                                                @csrf

                                                <div class="input-group">
                                                    <label for="email">تایید ایمیل</label>
                                                    @if(!$user->emailVerified())
                                                        <button type="button" class="btn input-edit"><i class="si-edit"></i></button>
                                                    @endif
                                                    <input id="email" type="text" name="input" style="background-color: #fff !important;"
                                                           disabled value="{{ $user->email }}" class="ltr">
                                                    @if($user->emailVerified())
                                                        <span class="btn text-success fw-700"><i class="si-check-r"></i></span>
                                                    @else
                                                        <button type="button" class="btn" data-jsc="ajax-request" data-after-failed="failedSentToken"
                                                                data-after-success="closure" data-fn="afterSentToken" data-before-send="addInputValue"
                                                                data-ajax='{"route":"{{ route('verification.send.code') }}","auth_method":"OtpBased"}'>
                                                            <span>ارسال کد</span>
                                                        </button>
                                                        <button type="submit" class="btn d-none">ذخیره</button>
                                                    @endif
                                                </div>
                                            </form>
                                            @if(!$user->emailVerified())
                                                <form action="{{ route('verification.fields.verify') }}" class="verify mt-3 d-none"
                                                      method="post" data-jsc="ajax-form" data-after-success="closure" data-fn="verifyAction">
                                                    @csrf

                                                    <div class="d-flex flex-column" style="gap: calc(var(--base-gutter));">
                                                        <input type="hidden" name="auth_method" value="OtpBased">
                                                        <input type="hidden" name="input" value="{{ $user->email }}">

                                                        @relativeInclude('partials._verify-opt-section', ['userLogin' => $user->email])
                                                        <button class="btn-primary w-100"><span>تایید</span><i class="si-arrow-left-r"></i></button>
                                                        <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request" data-after-failed="failedSentToken"
                                                                data-after-success="closure" data-fn="resendVerificationCode" data-before-send="addInputValue"
                                                                data-ajax='{"route":"{{ route('verification.send.code') }}","input":"{{ $user->email }}"}'>
                                                            <span>ارسال مجدد (</span>
                                                            <span class="text-danger-80" data-start="120" data-jsc="countdown">120</span>
                                                            <span>ثانیه</span>
                                                            <span>)</span>
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    @endif

                                </div>
                                <div class="footer d-flex">
                                    <form action="{{ route('auth.logout') }}" class="me-auto" method="get"
                                          data-jsc="ajax-form" data-after-success="refresh">
                                        @csrf

                                        <button class="btn-outline-danger "><i class="icon si-sign-out text-danger fs-20"></i><span>خروج از سایت</span></button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('Script::auth')
@endsection
