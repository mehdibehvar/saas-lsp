<form class="content tab-content " action="{{ route('auth.register') }}" autocomplete="off"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <i class="icon si-tablet-r"></i>
    <h3 class="title">ثبت نام</h3>

    <div class="inputs">
        <div class="input lg">
            <input type="display_name" name="display_name" autocomplete="new">
            <label>نام و نام خانوادگی</label>
        </div>
    </div>

    <div class="inputs">
        <div class="input lg">
            <input type="email" name="email" class="ltr" autocomplete="new">
            <label>ایمیل</label>
        </div>
    </div>

    <div class="inputs">
        <div class="input lg">
            <input type="text" name="mobile" class="ltr" autocomplete="new">
            <label>شماره موبایل</label>
        </div>
    </div>

    <div class="inputs">
        <div class="input lg">
            <input type="password" name="password" class="ltr" autocomplete="new-password">
            <label>رمز عبور</label>
        </div>
    </div>

    <div class="inputs">
        <div class="input lg">
            <input type="password" name="password_confirmation" class="ltr" autocomplete="new-password">
            <label>تکرار رمز عبور</label>
        </div>
    </div>

    <button class="btn-primary w-100"><span>ثبت نام</span><i class="si-arrow-left-r"></i></button>
</form>
