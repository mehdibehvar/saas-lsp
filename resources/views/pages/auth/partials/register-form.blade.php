<form class="content tab-content ajax-form" action="{{ route('auth.register') }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="auth_method" value="PasswordBased">
    <input type="hidden" name="backurl" value="{{ route('auth.verify-form') }}">
    <i class="icon si-tablet-r"></i>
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

    <div class="inputs">
        <div class="input lg">
            <input type="password" name="password_confirmation" class="ltr">
            <label>تکرار رمز عبور</label>
        </div>
    </div>

    <button class="btn-primary w-100"><span>ثبت نام</span><i class="si-arrow-left-r"></i></button>
</form>
