<form class="ajax-form card card-login wizard-item" action="{{ route('auth.login') }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="PasswordBased">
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
                <a href="{{ route('auth.reset.password') }}" class="transparent fs-13 " style="width: 180px;line-height: 54px;">فراموش کردید؟</a>
            </div>
        </div>

        <button class="btn-primary w-100"><span>ورود</span><i class="si-arrow-left-r"></i></button>

        @php($userLoginFields = json_decode(setting('user_login_fields', "[]"), true))
        @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
            <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request"
                    data-before-send="addInputValue" data-after-success="wizard" data-wizard=".card-verification"
                    data-ajax='{"route":"{{ route('auth.send.otp') }}", "auth_method":"OtpBased"}'>
                <i class="si-comment-text-r"></i>
                <span>ورود با کد یکبار مصرف</span>
            </button>
        @endif
    </div>
</form>
