<small class="t-small mt-neg-12">
    @isset($userLogin)
        @if(is_valid_email($userLogin))
            {!! sprintf('کد ورود برای ایمیل ( ٪s ) ارسال شد. لطفا پوشه اینباکس و اسپم خود را چک کنید.', "<span class='user-login'>{$userLogin}</span>") !!}
        @elseif(is_valid_mobile($userLogin))
            {!! sprintf('کد پیامک شده برای ( ٪s ) را وارد کنید.', "<span class='user-login'>{$userLogin}</span>") !!}
        @else
            {!! sprintf('کد ورود برای شما ارسال شد.') !!}
        @endif
    @else
        {!! sprintf('کد ورود برای شما ارسال شد.') !!}
    @endisset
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
