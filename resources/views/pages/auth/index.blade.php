@extends('layouts.base-simple')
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

                        <div class="content tab-content active">
                            <div class="card-wizard">
                                @relativeInclude('partials._auth-form')
                                @if(setting('can_user_logged_in_with_password'))
                                    @relativeInclude('partials._login-form')
                                @endif
                                @relativeInclude('partials._verification-form')
                            </div>
                        </div>

                        @relativeInclude('partials._register-form')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('footer')
    <style>
        .card-wizard > * {
            display: flex;
        }

        .card-wizard > :not(.active) {
            display: none;
        }
    </style>
    @include('Script::auth')
    @if(setting('google_recaptcha_v3_status'))
        <script src="https://www.google.com/recaptcha/api.js?hl={{ config('app.locale') }}"
                async="" defer=""></script>
        <script>function submitLoginForm(){$('#login-form').trigger('submit');}</script>
        <script>function submitRegisterForm(){$('#register-form').trigger('submit');}</script>
        <script>function submitVerificationForm(){$('#verification-form').trigger('submit');}</script>
    @endif
@endsection
