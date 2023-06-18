@php($isReset = isset($reset) && $reset)
<form action="{{ route('auth.verify-otp') }}" method="post"
      data-jsc="ajax-form" data-after-success="refresh"
      class="card wizard-item card-verification">
    @csrf
    <input type="hidden" name="backurl" value="{{ $isReset ? route('auth.reset.form') : url('') }}">
    <input type="hidden" name="input" value="">
    <input type="hidden" name="auth_method" value="OtpBased">
    <input type="hidden" name="password-reset" value="1">

    <div class="header">
        <button type="button" class="icon sm lg white btn-circle wizard-cta" data-wizard="{{ $isReset ? '.card-reset' : '.card-login' }}">
            <i class="si-arrow-right-r"></i>
        </button>
        <h3 class="title">ثبت کد تایید</h3>
    </div>

    <div class="">
        <small class="t-small mt-neg-12">کد فرستاده شده برای
            ( {{ \Illuminate\Support\Facades\Cookie::get('user_login') }} ) را وارد کنید</small>
        <div class="inputs number ltr">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
            <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="----">
        </div>

        <input type="hidden" name="otp" value="">
        <button class="btn-primary w-100">
            @if($isReset)
                <span>بازیابی</span>
            @else
                <span>ورود</span>
            @endif
            <i class="si-arrow-left-r"></i>
        </button>
        <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request"
                data-before-send="addInputValue" data-after-success="wizard" data-wizard=".card-verification"
                data-ajax='{"route":"{{ route('auth.send-otp') }}", "auth_method":"OtpBased"}'>
            <span>ارسال مجدد (</span>
            <span><span class="text-danger-80" data-start="120" data-jsc="countdown">120</span> ثانیه</span>
            <span>)</span>
        </button>
    </div>

</form>
