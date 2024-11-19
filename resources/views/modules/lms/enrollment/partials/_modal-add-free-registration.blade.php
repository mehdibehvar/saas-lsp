<form class="modal sm" id="modal-free-enrollment" data-after-success="refresh"
    action="{{ safe_route('lms.enrollment.free') }}" method="POST" data-jsc="ajax-form">
    @csrf
    <div class="card position-relative">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن ثبت نامی جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="user_id" class="select2-template" data-template="users"
                    data-ajax_url="{{ safe_route('core.user.getForSelect') }}"></select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                {{-- <select name="product_id" class="select2" id="product_chapter_lists"> --}}
                </select>
                <select id="product_chapter_lists" name="product_id" data-placeholder="انتخاب دوره" class="select2-standard"
                    data-class="sm" data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                </select>
            </div>
            <div class="input-group">
                <div class="input">
                    <input type="text" name="pay_amount" style="text-align: left; direction: ltr">
                    <label>مبلغ پرداختی</label>
                </div>
            </div>
            <div class="input textarea">
                <textarea name="description"></textarea>
                <label>دلیل ثبت نام را بنویسید</label>
            </div>
            <label>
                <input type="checkbox" name="check" value="on">
                از ثبت نام این کاربر مطمئن هستم.
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ارسال</button>
        </div>
    </div>
</form>
