@extends('layouts.base')
@section('title', 'پروفایل / ویرایش')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="index.php" class="item active">
                    <i class="icon si-user"></i>
                    <div class="text">
                        <span class="title">نام کامل و نمایشی شما</span>
                    </div>
                </a>
                <a href="index.php" class="item">
                    <i class="icon si-smartphone"></i>
                    <div class="text">
                        <span class="title">ثبت شماره موبایل</span>
                    </div>
                </a>
                <a href="index.php" class="item">
                    <i class="icon si-shield-cross"></i>
                    <div class="text">
                        <span class="title">تغیر رمز عبور</span>
                    </div>
                </a>
            </div>
            <form class="row content tab-content padding ajax-form flex-column"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  action="{{ route('core.user.update-info') }}"
                  method="post">
                @csrf
                @method('PUT')
                <div class="col-xl-4 col-md-6">
                    <label>نام و نام خانوادگی</label>
                </div>
                <div class="col-xl-4 col-md-6">
                    <input name="real_name" type="text"
                           value="{{ \App\Core\User\Facades\UserService::user()->real_name }}"
                           placeholder="نام و نام خانوادگی ...">
                </div>
                <div class="col-xl-4 col-md-6">
                    <label class="mt-2">نام نمایشی در سایت</label>
                </div>
                <div class="col-xl-4 col-md-6">
                    <input name="display_name" type="text"
                           value="{{ \App\Core\User\Facades\UserService::user()->display_name }}"
                           placeholder="نام نمایشی ...">
                </div>
                <div class="col-xl-4 col-md-6">
                    <button class="btn-primary px-5 mt-2">ارسال</button>
                </div>
            </form>
            <form class="row content tab-content padding ajax-form flex-column" id="mobile-form"
                  action="/app/profile/savemobile" method="post">
                <input type="hidden" name="step" value="1">
                <div class="col-xl-4 col-md-6">
                    <label>ثبت شماره موبایل</label>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="input-group" id="mobile-number">
                        <input type="text" name="mobile" class="ltr" style="letter-spacing: 2px;" value="09168167426"
                               placeholder="۰۹-- --- ----">
                        <i class="si-smartphone max-w-fit"></i>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <button class="btn-primary px-5 mt-2">ثبت موبایل</button>
                </div>
            </form>
            <form class="row content tab-content active padding ajax-form flex-column"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  action="{{ route('core.user.update-password') }}" method="post">
                @csrf
                @method('PUT')
                <div class="col-xl-4 col-md-6">
                    <label>تغیر رمز عبور</label>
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
                    <button class="btn-primary px-5 mt-2">ارسال</button>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
@endsection
