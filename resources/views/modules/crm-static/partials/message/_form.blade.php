<form class="list-row-simple bg-secondary-7 m-0 message-form d-none" method="POST" action="/"
          data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row align-items-center">
        <div class="col-12 pb-4">
            <label class="btn sm border-0">
                <input type="radio" name="channel" value="sms" class="input-alternative">
                <i class="si-comment-text"></i>
                <span>پیامک</span>
            </label>
            <label class="btn sm border-0">
                <input type="radio" name="channel" value="email" class="input-alternative">
                <i class="si-email"></i>
                <span>ایمیل</span>
            </label>
            <label class="btn sm border-0">
                <input type="radio" name="channel" value="whatsapp" class="input-alternative">
                <i class="si-whatsapp"></i>
                <span>واتس‌آپ</span>
            </label>
            <label class="btn sm border-0">
                <input type="radio" name="channel" value="telegram" class="input-alternative">
                <i class="si-telegram"></i>
                <span>تلگرام</span>
            </label>
        </div>
        <div class="col-lg-4">
            <label class="fw-500">چه پیامی ارسال می‌کنید؟</label>
            <div class="list">
                <label>
                    <input type="radio" name="template" value="">
                    خرید
                </label>
                <label>
                    <input type="radio" name="template" value="">
                    فروش
                </label>
                <label>
                    <input type="radio" name="template" value="">
                    اطلاع رسانی
                </label>
            </div>
        </div>
        <div class="col-lg-8">
            <textarea name="" id="" rows="3" placeholder="متن پیام ...">سلام میلاد عزیز
وقت بخیر
دوره متخصص php با موفقیت برای شما فعال شد            </textarea>
        </div>
        <div class="col-xxxl-9 col-xxl-7 d-none d-xxl-block"></div>
        <div class="col-xxxl-2 col-xxl-3 col-sm-8 me-auto me-xxl-0">
            <label class="float-xxl-start">
                <input type="checkbox" class="switch">
                مطمئن هستید؟
            </label>
        </div>
        <div class="col-xxxl-1 col-xxl-2 col-sm-4">
            <button class="btn-success sm w-100">ارسال</button>
        </div>
    </div>
</form>
