<div method="post" action="{{ route('auth.pre.login') }}" id="pre-login" data-jsc="ajax-form" data-stable="true"
      data-after-success="wizard" data-wizard="{{ setting('can_user_logged_in_with_password') ? '.card-login' : '.card-verification' }}" class="card card-auth wizard-item active">
    @csrf

    <i class="icon si-tablet-r"></i>
    <h3 class="title">اگر حساب کاربری دارید، وارد شوید:</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                @php($userLoginFields = get_user_login_fields())
                <input type="{{ count($userLoginFields) == 1 && in_array('email', $userLoginFields) ? 'email' : 'text' }}" name="input" required
                       class="ltr required-field en-number {{ setting('google_recaptcha_v3_status') ? 'recaptcha-submit' : '' }}">
                <label>{{ auth_label() }}</label>
            </div>
        </div>
               
        @if(setting('can_user_logged_in_with_password', true))
            @relativeInclude('_submit-btn', ['content' => '<span>ورود</span><i class="si-arrow-left-r"></i>', 'callback' => 'submitPreLoginForm'])
        @else
            @php($userLoginFields = get_user_login_fields())
            @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
                @relativeInclude('_send-verification-code-btn', [
                    'text' => '<span>ورود با کد یکبار مصرف</span>',
                    'attributes' => 'data-after-success="wizard" data-wizard=".card-verification"'
                ])
            @endif
        @endif

    </div>
</div>
