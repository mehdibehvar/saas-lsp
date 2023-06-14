<form class="content tab-content active ajax-form" action="{{ route('auth.login') }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <i class="icon si-tablet-r"></i>
    <input type="hidden" name="auth_method" value="PasswordBased">
    <h3 class="title">ورود با رمز عبور</h3>
    <div class="inputs">
        <div class="input lg">
            <input type="text" name="input" class="ltr">
            <label>شماره موبایل یا ایمیل</label>
        </div>
    </div>

    <div class="inputs">
        <div class="input lg">
            <input type="password" name="password" class="ltr">
            <label>رمز عبور</label>
        </div>
    </div>

    <button class="btn-primary w-100"><span>ورود</span><i class="si-arrow-left-r"></i></button>
    <button type="button" class="btn-outline-primary w-100" data-jsc="ajax-request"
            data-before-send="addInputValue" data-after-success="wizard" data-wizard=".card-verification"
            data-ajax='{"route":"{{ route('auth.send-otp') }}", "auth_method":"OtpBased"}'>
        <i class="si-comment-text-r"></i>
        <span>ورود با کد یکبار مصرف</span>
    </button>
</form>
