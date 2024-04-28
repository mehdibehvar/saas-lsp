@extends('layouts.base-simple')
@section('title', 'ورود به سایت')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxxl-4 col-xxl-5 col-xl-6 col-lg-7 col-md-9">
                    <div class="card" data-jsc="tabs" id="auth-tab-content">
                        <div class="card-info flex-row justify-content-center">
                            <a class="item right {{ !isset($tab) || $tab === 'login' ? 'active' : '' }}">
                                <div class="text d-flex">
                                    <span class="title">ورود به سایت</span>
                                </div>
                            </a>
                            <a class="item left {{ isset($tab) && $tab === 'register' ? 'active' : '' }}">
                                <div class="text d-flex">
                                    <span class="title">عضویت در سایت</span>
                                </div>
                            </a>
                        </div>

                        <div class="content tab-content {{ !isset($tab) || $tab === 'login' ? 'active' : '' }}">
                            <div class="card-wizard">
                                @relativeInclude('partials._auth-form')
                                @if(setting('can_user_logged_in_with_password'))
                                    @relativeInclude('partials._login-form')
                                @endif
                                @relativeInclude('partials._verification-form')
                                @relativeInclude('partials._reset-verification-form')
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
    @include('Script::auth')
@endsection
