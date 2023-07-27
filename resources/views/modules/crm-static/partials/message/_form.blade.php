<form class="list-row-simple bg-secondary-7 m-0 message-form d-none" method="POST" action="/"
          data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row">
        <div class="col-12 pb-4">
            <label class="btn sm border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="sms" class="input-alternative">
                <i class="si-comment-text"></i>
                <span>پیامک</span>
            </label>
            <label class="btn sm border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="email" class="input-alternative">
                <i class="si-email"></i>
                <span>ایمیل</span>
            </label>
            <label class="btn sm border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="whatsapp" class="input-alternative">
                <i class="si-whatsapp"></i>
                <span>واتس‌آپ</span>
            </label>
            <label class="btn sm border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="telegram" class="input-alternative">
                <i class="si-telegram"></i>
                <span>تلگرام</span>
            </label>
        </div>
        <div class="col-md-5 col-xxl-3 pb-4 pb-md-0">
            <label class="fw-500 mb-3">چه پیامی ارسال می‌کنید؟</label>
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
        <div class="col-md-7 col-xxl-9">
            <label class="fw-500 mb-3">متن پیام خود را بنویسید</label>
            <textarea class="h-fit" name="" rows="3" placeholder="متن پیام ...">سلام میلاد عزیز
وقت بخیر
دوره متخصص php با موفقیت برای شما فعال شد            </textarea>
        </div>
        <div class="col-12">
            <div class="row align-items-center">
                <div class="col-xxxl-9 col-xxl-7 d-none d-xxl-block"></div>
                <div class="col-xxxl-2 col-xxl-3 col-md-4 col-7 me-auto me-xxl-0 d-flex">
                    <label class="float-xxl-start">
                        <input type="checkbox" class="switch">
                        مطمئن هستید؟
                    </label>
                </div>
                <div class="col-xxxl-1 col-xxl-2 col-md-3 col-5">
                    <button class="btn-success sm w-100">ارسال</button>
                </div>
            </div>
        </div>
    </div>
</form>
