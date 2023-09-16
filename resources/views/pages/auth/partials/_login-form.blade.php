<form class="ajax-form card card-login wizard-item" action="{{ route('auth.login') }}" id="login-form"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="password">
    <input type="hidden" name="input" value="">

    <div class="header d-flex align-items-center">
        <button type="button" class="icon sm lg white btn-circle wizard-cta m-0" data-wizard=".card-auth">
            <i class="si-arrow-right-r"></i>
        </button>
        <h3 class="card-heading">ورود به وبسایت</h3>
    </div>

    <div class="">
        <div class="inputs">
            <div class="input lg align-items-center">
                <input type="password" name="password" class="ltr" style="border-left: solid 1px var(--input-group-child-border) !important;">
                <label>رمز عبور</label>
                <a href="{{ route('auth.reset-password.request') }}" class="transparent fs-13 "
                   style="width: 180px;line-height: 54px;">فراموش کردید؟</a>
            </div>
        </div>

        @if(setting('google_recaptcha_v3_status') && app()->isProduction())
            {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::displaySubmit('login-form', '<span>ورود</span><i class="si-arrow-left-r"></i>', ['data-size' => 'invisible', 'class' => 'btn-primary w-100']) !!}

            {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::renderJs(config('app.locale')) !!}
        @else
            <button class="btn-primary w-100"><span>ورود</span><i class="si-arrow-left-r"></i></button>
        @endif

        @php($userLoginFields = get_user_login_fields())
        @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
            <button type="button" class="btn-outline-primary w-100 send-code" data-jsc="ajax-request"
                    data-after-success="wizard" data-wizard=".card-verification"
                    data-ajax='{"route":"{{ route('verification.send.code') }}"}'>
                <i class="si-comment-text-r"></i>
                <span>ورود با کد یکبار مصرف</span>
            </button>
        @endif
    </div>
</form>
