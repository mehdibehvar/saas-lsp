<form class="ajax-form card card-login wizard-item"  id="login-form"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="password">
    <input type="hidden" name="input" value="" id="login-user-input">

    <div class="header d-flex align-items-center">
        <button type="button" class="icon sm lg white btn-circle wizard-cta m-0" data-wizard=".card-auth">
            <i class="si-arrow-right-r"></i>
        </button>
        <h3 class="card-heading">رمز عبور را وارد کنید</h3>
    </div>

    <div class="">
        <div class="inputs">
            <div class="input lg align-items-center">
                <input type="password" name="password" style="border-left: solid 1px var(--input-group-child-border) !important;"
                       class="ltr {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}">
                <label>رمز عبور</label>
                <a id="reset-btn" data-jsc="ajax-request" data-ajax='{"route":"{{ safe_route('verification.send.code') }}"}'
                   data-after-success="wizard" data-wizard=".card-reset-verification"
                   href="#" class="btn-white sm px-4">فراموش کردید؟</a>
            </div>
        </div>

        @relativeInclude('_submit-btn', ['content' => '<span>ورود</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitLoginForm','btn_id'=>'submit_login_btn'])
        @php($userLoginFields = get_user_login_fields())
        @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
            @relativeInclude('_send-verification-code-btn', [
                'btn_id'=>'send_login_otp_btn',
                'text' => '<span>ورود با کد یکبار مصرف</span>',
                'attributes' => 'data-after-success="wizard" data-wizard=".card-verification"'
            ])
        @endif
    </div>
</form>
