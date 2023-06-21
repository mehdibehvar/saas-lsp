<small class="t-small mt-neg-12">کد فرستاده شده برای
    ( <span class="user-login">{{ $userLogin ?? '' }}</span> ) را وارد کنید</small>
<div class="inputs number ltr">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
    <input type="text" maxlength="1" class="text-center jump-next-input" placeholder="-">
</div>

<input type="hidden" name="otp" value="">
<button class="btn-primary w-100">
    <span>{{ $btnText }}</span>
    <i class="si-arrow-left-r"></i>
</button>
