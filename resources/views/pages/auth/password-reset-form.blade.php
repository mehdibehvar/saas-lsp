@extends('layouts.base-simple')
@section('title', 'تنظیم رمز عبور جدید')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxxl-4 col-xl-5 col-lg-6 col-md-9">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <div class="item right active">
                                <div class="text d-flex">
                                    <span class="title">تنظیم رمز عبور جدید</span>
                                </div>
                            </div>
                        </div>

                        <div class="content tab-content active">

                            <form class="card" action="{{ safe_route('auth.reset-password') }}"
                                  method="post" data-jsc="ajax-form" data-after-success="refresh">
                                @csrf
                                <input type="hidden" name="backurl" value="{{ url('') }}">

                                <h3 class="title">تنظیم رمز عبور جدید</h3>

                                <div class="">
                                    <div class="inputs">
                                        <div class="input-group">
                                            <label>رمز عبور جدید</label>
                                            <input type="password" name="password" class="text-center">
                                        </div>
                                    </div>

                                    <div class="inputs">
                                        <div class="input-group">
                                            <label>تکرار رمز عبور</label>
                                            <input type="password" name="password_confirmation" class="text-center">
                                        </div>
                                    </div>

                                    <button class="btn-primary w-100">
                                        <span>ذخیره</span>
                                        <i class="si-arrow-left-r"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
