<form class="ajax-form card card-reset wizard-item active" action="{{ route('auth.send.otp') }}"
      method="post" data-jsc="ajax-form" data-after-success="wizard" data-wizard=".card-verification">
    @csrf
    <input type="hidden" name="auth_method" value="OtpBased">

    <i class="icon si-tablet-r"></i>
    <h3 class="title">بازیابی رمز عبور</h3>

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

        <button class="btn-primary w-100"><span>بازیابی</span><i class="si-arrow-left-r"></i></button>
    </div>
</form>
