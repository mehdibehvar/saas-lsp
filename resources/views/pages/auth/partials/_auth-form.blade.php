<form action="{{ safe_route('verification.send.code') }} "
       id="pre-login" data-jsc="ajax-form" data-stable="true" method="post"
       data-after-success="wizard" data-wizard=".card-verification"
       class="card card-auth wizard-item active loading-after-submit">
    @csrf

    <i class="icon si-log-in-r"></i>
    <h3 class="title">برای ورود {{ auth_label() }} خود را وارد کنید</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                @php($userLoginFields = get_user_login_fields())
                <input type="{{ count($userLoginFields) == 1 && in_array('email', $userLoginFields) ? 'email' : 'text' }}" name="input" required
                       class="ltr required-field en-number {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}">
                <label>{{ auth_label() }}</label>
            </div>
        </div>

        @php($userLoginFields = get_user_login_fields())
        @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
            <button type="button" class="btn-primary w-100 send-code"
                    {!! setting('google_recaptcha_v3_status') ? 'onclick="sendVerificationCode(this)" data-size="invisible" data-sitekey="'.config('captcha.sitekey').'"' : 'data-jsc="ajax-request"' !!}
                    data-after-success="wizard" data-wizard=".card-verification"
                    data-ajax='{"route":"{{ safe_route('verification.send.code') }}"}'>
                <i class="{{ isset($icon) && $icon ? $icon : 'si-comment-text-r' }}"></i>
                <span>ورود با کد یکبار مصرف</span>
            </button>
        @endif

    </div>
</form>
