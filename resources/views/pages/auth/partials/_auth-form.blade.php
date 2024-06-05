<form  
       id="pre-login"  data-stable="true"
       data-after-success="wizard" data-wizard="{{ setting('can_user_logged_in_with_password') ? '.card-login' : '.card-verification' }}"
       class="card card-auth wizard-item active {{ !setting('can_user_logged_in_with_password') ? 'loading-after-submit' : '' }}">
    @csrf

    <i class="icon si-log-in-r"></i>
    <h3 class="title">برای ورود {{ auth_label() }} خود را وارد کنید</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                @php($userLoginFields = get_user_login_fields())
                <input id="unique_key" type="{{ count($userLoginFields) == 1 && in_array('email', $userLoginFields) ? 'email' : 'text' }}" name="input" required
                       class="ltr required-field en-number {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}">
                <label>{{ auth_label() }}</label>
            </div>
        </div>
               
        @if(setting('can_user_logged_in_with_password', true))
            @relativeInclude('_submit-btn', ['content' => '<span>ورود</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitPreLoginForm','btn_id'=>'pre_login_btn'])
        @else
            @php($userLoginFields = get_user_login_fields())
            @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
                @relativeInclude('_send-verification-code-btn', [
                    'btn_id'=>'send_auth_otp_btn',
                    'text' => '<span>ورود با کد یکبار مصرف</span>',
                    'attributes' => 'data-after-success="wizard" data-wizard=".card-verification"'
                ])
            @endif
        @endif

    </div>
</form>
