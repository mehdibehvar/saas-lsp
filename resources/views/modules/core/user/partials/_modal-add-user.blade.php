<form class="modal sm" id="modal-create-user" data-jsc="ajax-form" data-after-success="refresh" method="POST"
      action="{{ safe_route('core.user.create') }}">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن کاربر جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>نام کاربر</label>
                <input type="text" name="real_name">
            </div>
            <div class="input-group">
                <label>شماره موبایل</label>
                <input type="text" name="mobile" class="ltr">
            </div>
            <div class="input-group">
                <label>ایمیل کاربر</label>
                <input type="text" name="email" class="ltr">
            </div>
            <div class="input-group">
                <label>پسورد کاربر</label>
                <input type="password" name="password" class="ltr">
            </div>
            <div class="input-group">
                <label>نقش کاربر</label>
                <select name="position_id"  class="select2-standard" data-ajax_url="{{ safe_route('hr.position.getForSelect', ['key' => 'id']) }}"></select>
            </div>
            <div class="input-group">
                <label>نقش های جایگزین</label>
                <select name="other_positions[]" multiple class="select2-standard" data-ajax_url="{{ safe_route('hr.position.getForSelect', ['key' => 'id']) }}"></select>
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
