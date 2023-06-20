<div class="ajax-form card card-auth wizard-item active">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">اگر حساب کاربری دارید، وارد شوید:</h3>

    <div class="">
        <div class="inputs">
            <div class="input lg">
                <input type="text" name="input" class="ltr">
                @if($userLoginFields = setting('user_login_fields'))
                    <label>
                        @php($available = config('platform.available_user_login_fields'))
                        @foreach(json_decode($userLoginFields, true) as $field)
                            <span>{{ isset($available[$field]) ? $available[$field] : $field }}</span>
                            @if(!$loop->last)
                                <span>یا</span>
                            @endif
                        @endforeach
                    </label>
                @else
                    <label>شماره موبایل</label>
                @endif
            </div>
        </div>

        @if(setting('can_user_logged_in_with_password'))
            <button class="btn-primary w-100 wizard-cta" data-wizard=".card-login">
                <span>ورود</span><i class="si-arrow-left-r"></i>
            </button>
        @else
            @php($userLoginFields = json_decode(setting('user_login_fields', "[]"), true))
            @if (in_array('email', $userLoginFields) || in_array('mobile', $userLoginFields))
                <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request"
                        data-before-send="addInputValue" data-after-success="wizard" data-wizard=".card-verification"
                        data-ajax='{"route":"{{ route('auth.send.otp') }}", "auth_method":"OtpBased"}'>
                    <i class="si-comment-text-r"></i>
                    <span>ورود با کد یکبار مصرف</span>
                </button>
            @endif
        @endif

    </div>
</div>
