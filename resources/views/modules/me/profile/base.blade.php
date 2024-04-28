@extends('layouts.base')
@section('title', 'پروفایل / ویرایش')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['پروفایل / ویرایش'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <div class="item tab active">
                    <i class="icon si-user"></i>
                    <div class="text">
                        <span class="title">ویرایش نام</span>
                    </div>
                </div>
                <div class="item tab">
                    <i class="icon si-smartphone"></i>
                    <div class="text">
                        <span class="title">موبایل</span>
                    </div>
                </div>
                <div class="item tab">
                    <i class="icon si-shield-cross"></i>
                    <div class="text">
                        <span class="title">رمز عبور</span>
                    </div>
                </div>
            </div>
            <form class="content tab-content active padding ajax-form"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  action="{{ safe_route('core.user.update-info') }}"
                  method="post">
                @csrf
                @method('PUT')
                <div class="row padding flex-column">
                    <div class="col-xl-4 col-md-6">
                        <label class="fw-700">نام و نام خانوادگی</label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="real_name" type="text"
                               value="{{ \App\Core\User\Facades\UserService::user()->real_name }}"
                               placeholder="نام و نام خانوادگی ...">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <label class="mt-1 fw-700">نام نمایشی در سایت</label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="display_name" type="text"
                               value="{{ \App\Core\User\Facades\UserService::user()->display_name }}"
                               placeholder="نام نمایشی ...">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <button class="btn-primary px-5 mt-3">ارسال</button>
                    </div>
                </div>
            </form>
            <form class="content tab-content padding ajax-form" id="mobile-form"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  action="{{ safe_route('core.user.update-mobile') }}"
                  method="post">
                @csrf
                @method('PUT')
                <div class="row padding flex-column">
                    <div class="col-xl-4 col-md-6">
                        <label class="fw-700">ثبت شماره موبایل</label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="input-group" id="mobile-number">
                            <input type="text" name="input" class="ltr" style="letter-spacing: 2px;"
                                   value="{{ \App\Core\User\Facades\UserService::user()->mobile }}"
                                   placeholder="۰۹-- --- ----">
                            <i class="si-smartphone max-w-fit"></i>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <button class="btn-primary px-5 mt-3">ثبت موبایل</button>
                    </div>
                </div>
            </form>
            <form class="content tab-content padding ajax-form"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  action="{{ safe_route('core.user.update-password') }}" method="post">
                @csrf
                @method('PUT')
                <div class="row flex-column padding">
                    <div class="col-xl-4 col-md-6">
                        <label class="fw-700">تغیر رمز عبور</label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="current_password" type="password" class="ltr" placeholder="رمز عبور کنونی شما">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="password" type="password" class="ltr" placeholder="رمز جدید">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="password_confirmation" type="password" class="ltr" placeholder="تکرار رمز جدید">
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <button class="btn-primary px-5 mt-3">ارسال</button>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
@endsection
