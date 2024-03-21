<small class="t-small mt-neg-12 input-messages fs-15">
    @if(!isset($userLogin) || !is_valid_email($userLogin) || !is_valid_mobile($userLogin))
        <small class="other message d-none">{!! sprintf('کد ورود برای %s ارسال شد.', '<span class="user-login"></span>') !!}</small>
        <small class="email message d-none">{!! sprintf('کد ورود برای ایمیل ( %s ) ارسال شد.<br /> لطفا پوشه اینباکس و اسپم خود را چک کنید.', "<span class='user-login'></span>") !!}</small>
        <small class="mobile message d-none">{!! sprintf('کد پیامک شده برای ( %s ) را وارد کنید.', "<span class='user-login'></span>") !!}</small>
    @elseif(is_valid_email($userLogin))
        {!! sprintf('کد ورود برای ایمیل ( %s ) ارسال شد.<br /> لطفا پوشه اینباکس و اسپم خود را چک کنید.', "<span class='user-login'>{$userLogin}</span>") !!}
    @elseif(is_valid_mobile($userLogin))
        {!! sprintf('کد پیامک شده برای ( ٪s ) را وارد کنید.', "<span class='user-login'>{$userLogin}</span>") !!}
    @endif
</small>

<div class="inputs number ltr">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
    <input type="text" inputmode="numeric" maxlength="1" class="text-center jump-next-input en-number" placeholder="-">
</div>

<input type="hidden" name="otp" value="">
