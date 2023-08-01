<form class="list-row-simple bg-secondary-7 m-0 message-form d-none" method="POST" action="/"
          data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row justify-content-between" style="--bs-gutter-x: 2.5rem !important;">
        <div class="col-12 pb-4">
            <label class="btn border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="sms" class="input-alternative">
                <i class="si-comment-text"></i>
                <span>پیامک</span>
            </label>
            <label class="btn border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="email" class="input-alternative">
                <i class="si-email"></i>
                <span>ایمیل</span>
            </label>
            <label class="btn border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="whatsapp" class="input-alternative">
                <i class="si-whatsapp"></i>
                <span>واتس‌آپ</span>
            </label>
            <label class="btn border-0 ms-2 mb-2">
                <input type="radio" name="channel" value="telegram" class="input-alternative">
                <i class="si-telegram"></i>
                <span>تلگرام</span>
            </label>
        </div>
        <div class="col-md-5 col-lg-6 col-xxl-4 col-xxxl-3 pb-4 pb-md-0">
            <label class="fw-500 mb-4">انتخاب قالب پیام</label>
            <ul class="board-tabs-vertical overflow-y-auto overflow-x-hidden show-scroll ltr-parent" style="max-height: 250px;">
                <li class="active">
                    <i class="si-clipboard-text-r"></i>
                    <span class="title">ثبت نام در دوره</span>
                </li>
                <li>
                    <i class="si-arrow-swap-r"></i>
                    <span class="title">ثبت نام وبینار</span>
                </li>
                <li>
                    <i class="si-credit-card-r"></i>
                    <span class="title">فعال سازی دوره</span>
                </li>
                <li>
                    <i class="si-procent-circle-r"></i>
                    <span class="title">پرداخت شهریه</span>
                </li>
                <li>
                    <i class="si-procent-circle-r"></i>
                    <span class="title">اطلاع رسانی</span>
                </li>
                <li>
                    <i class="si-procent-circle-r"></i>
                    <span class="title">ویرایش اطلاعات</span>
                </li>
            </ul>
        </div>
        <div class="col-md-7 col-lg-6 col-xxl-8 col-xxxl-9">
            <label class="fw-500 mb-4">متن پیام</label>
            <textarea class="h-fit border-0" name="" rows="6" placeholder="متن پیام ...">سلام میلاد عزیز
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
