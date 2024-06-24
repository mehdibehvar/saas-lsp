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
                        <span class="title">اطلاعات کاربری</span>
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
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="response-wrapper mt-1 alert">{!! $error !!}</p>
                @endforeach
            @endif
            <form class="content tab-content active padding ajax-form" data-jsc="ajax-form" data-after-success="refresh"
                action="{{ safe_route('core.user.update-info') }}" method="post">
                @csrf
                @method('PUT')
                <div class="row padding flex-column">
                @php($registerFields = (\App\Core\User\Services\Auth\AuthSetting::getInstance())->settings->registrationFields)
                    @foreach($registerFields as $key => $field)
                    <?php
                        if(in_array($field->name, ['password', 'mobile'])) {
                            continue;
                        }

                        $name = $field->name;
                    ?>   
                    <div class="col-xl-4 col-md-6">
                        <label class="fw-700">
                            {{$field->configs->label}}
                            @if($field->configs->require)
                            <span class="fw-100">(الزامی)</span>
                            @endif
                        </label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <input name="{{$name}}" type="text"
                            @if($field->configs->require)
                                required
                            @endif
                            value="{{ \Illuminate\Support\Facades\Auth::user()->$name }}"
                            placeholder="{{$field->configs->placeholder}}">
                    </div>
                    @endforeach
                    
                    <div class="col-xl-4 col-md-6">
                        <button class="btn-primary px-5 mt-3">ثبت مشخصات</button>
                    </div>
                </div>
            </form>
            <form class="content tab-content padding ajax-form" id="mobile-form" data-jsc="ajax-form"
                data-after-success="refresh" action="{{ safe_route('core.user.update-mobile') }}" method="post">
                @csrf
                @method('PUT')
                <div class="row padding flex-column">
                    <div class="col-xl-4 col-md-6">
                        <label class="fw-700">ثبت شماره موبایل</label>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="input-group" id="mobile-number">
                            <input type="text" name="input" class="ltr" style="letter-spacing: 2px;"
                                value="{{\Illuminate\Support\Facades\Auth::user()->mobile }}"
                                placeholder="۰۹-- --- ----">
                            <i class="si-smartphone max-w-fit"></i>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <button class="btn-primary px-5 mt-3">ثبت موبایل</button>
                    </div>
                </div>
            </form>
            <form class="content tab-content padding ajax-form" data-jsc="ajax-form" data-after-success="refresh"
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
