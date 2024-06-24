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
                                    <span class="title">تکمیل حساب کاربری</span>
                                </div>
                            </a>
                        </div>
                        <div class="content pt-4 tab-content active">

                            <div class="card">
                                <div class="card-body">
                                    <p class="text-warning">کاربر گرامی جهت استفاده از خدمات سایت باید اطلاعات حساب کاربری خود را تکمیل کنید.</p>

                                    @php($registerFields = (app('\App\Core\User\Services\Auth\AuthSetting'))->RegisterationFields);
                                    <?php dd($registerFields); ?>
                                </div>
                                <div class="footer d-flex">
                                    <form action="{{ route('v3.auth.logout') }}" class="me-auto" method="get"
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
