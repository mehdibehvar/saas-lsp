<div class="card card-auth wizard-item active">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">اگر حساب کاربری دارید، وارد شوید:</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                <input type="text" name="input" class="ltr required-field en-number">
                <label>{{ auth_label() }}</label>
            </div>
        </div>

        @if(setting('can_user_logged_in_with_password', true))
            <button class="btn-primary w-100 wizard-cta" data-wizard=".card-login">
                <span>ورود</span><i class="si-arrow-left-r"></i>
            </button>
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
