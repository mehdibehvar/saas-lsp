<form action="{{safe_route('core.notify.api.admin.v3.sms-code.store')}}"
      data-jsc="ajax-form" method="post"
      data-after-success="refresh">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('core.setting', ['module' => 'bpms', 'menu' => 'crm', 'tab'=>'sms-code']) }}">
    <h3 class="title">تعریف کد جدید</h3>
    <div class="input-group mt-2">
        <input type="number" required name="code" placeholder="کد">
        <input type="text" name="description" placeholder="توضیحات">
        <select name="target_event" data-placeholder="اقدام" class="select2 mx-2">
            <option value="">نامشخص</option>
            @foreach($targetEvents as $event)
                <option value="{{ $event->value }}">{{ $event->toPersian() }}</option>
            @endforeach
        </select>
        <input type="hidden" name="entity_type" value="lms_products">
        <select name="entity_id" data-placeholder="انتخاب محصول" class="select2-standard mx-2"
                data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
        </select>
    </div>
    <div class="col-12 mt-3">
        <div class="input textarea">
            <textarea name="reply_text" required rows="2">{{setting('default_reply_sms_code_text')}}</textarea>
            <label>متن پاسخ به کاربر ، پس از ارسال کد تعریف شده</label>
        </div>
    </div>
    <div class="col-12 mt-3">
        <label>
            <input class="switch" type="checkbox" name="user_registration">
            <span>ثبت نام کاربر در صورت عدم عضویت</span>
        </label>
    </div>
    <div class="col-12">
        <p class="fw-700 mb-2 mt-4">شماره های فعال ما برای ارسال کد {{config('services.sms.sender')}} می باشند</p>
    </div>
    <div class="col-12">
        <p class="fw-500 mb-2 mt-4">شما می توانید از متغیرهای زیر در محتوای پیامک استفاده
            کنید:</p>
    </div>
    <div class="col-12 vars ltr">
        <button data-jsc="copy" data-value="#user.full_name#"
                class="ms-1 d-inline-block t-subtitle mb-2 px-2"
                data-tooltip="برای کپی کلیک کنید"
                type="button">
            #user.full_name#
        </button>
    </div>
    <div class="col-md-3 col-sm-6 me-auto mt-3">
        <button type="submit" class="btn-primary float-start">
            ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
