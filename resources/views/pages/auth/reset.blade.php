@extends('layouts.base-simple')
@section('title', 'بازیابی رمز عبور')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxxl-4 col-xl-5 col-lg-6 col-md-9">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <div class="item right active">
                                <div class="text d-flex">
                                    <span class="title">بازیابی رمز عبور</span>
                                </div>
                            </div>
                        </div>

                        <div class="content tab-content active">
                            <div class="card-wizard">
                                @relativeInclude('partials._reset-form')
                                @relativeInclude('partials._verification-form', ['reset' => true])
                            </div>
                        </div>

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
        <script>function submitVerificationForm(){$('#reset-form').trigger('submit');}</script>
    @endif
@endsection
