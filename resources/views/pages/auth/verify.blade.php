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
                                        @relativeInclude('partials._verify-mobile')
                                    @endif

                                    @if(in_array('email', $verificationFields))
                                        @relativeInclude('partials._verify-email')
                                    @endif

                                </div>
                                <div class="footer d-flex">
                                    <form action="{{ safe_route('auth.logout') }}" class="me-auto" method="get"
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
