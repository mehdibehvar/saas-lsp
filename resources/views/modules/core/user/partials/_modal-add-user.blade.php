<form class="modal sm" id="modal-create-user" data-jsc="ajax-form" data-after-success="refresh" method="POST"
      action="{{ route('core.user.create') }}">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن کاربر جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input">
                <input type="text" name="real_name">
                <label>نام کاربر</label>
            </div>
            <div class="input">
                <input type="text" name="mobile" class="ltr">
                <label>شماره موبایل</label>
            </div>
            <div class="input">
                <input type="text" name="email" class="ltr">
                <label>ایمیل کاربر</label>
            </div>
            <div class="input">
                <input type="password" name="password" class="ltr">
                <label>پسورد کاربر</label>
            </div>
            <div class="input">
                <label>افزودن پوزیشن به کاربر</label>
                <select name="position" class="select2">
                    @foreach($positions as $position)
                        <option value="{{ $position->id }}">{{ $position->name_fa }}</option>
                    @endforeach
                </select>
            </div>
            <label class="mt-3">
                <input type="checkbox" name="got_acceptance_to_create_user">
                با ایشان برای ساخت اکانت کاربری هماهنگ کردم
            </label>
            <label>
                <input type="checkbox" name="mobile_verified">
                شماره موبایل تایید شده هست
            </label>
            <label>
                <input type="checkbox" name="email_verified">
                ایمیل تایید شده هست
            </label>
            <label class="mb-2">
                <input type="checkbox" name="send_login_info">
                نام کاربری و رمز برایشان پیامک شود؟
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ایجاد کاربر جدید</button>
        </div>
    </div>
</form>
