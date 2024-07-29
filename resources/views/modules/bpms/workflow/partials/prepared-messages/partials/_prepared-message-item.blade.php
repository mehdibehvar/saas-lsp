<div class="list-row sm grid">
    <div class="content">
        <div class="scrollable">
            <i class="icon si-comment-text-r"></i>
            <div class="list-col lg">
                @php
                $preparedMessage = FAKER('prepared-message');
                @endphp
                <span class="title">{{ $preparedMessage['name_fa'] }}</span>
                <small class="subtitle">{{ $preparedMessage['code'] }}</small>
            </div>
            <div class="list-col sm flex-row">
                @php
                    $icons = ['<i class="badge-secondary-light sm rounded fs-15 si-telegram"></i>', '<i class="badge-secondary-light sm rounded fs-15 si-whatsapp"></i>', '<i class="badge-secondary-light sm rounded fs-15 si-comment-text"></i>', '<i class="badge-secondary-light sm rounded fs-15 si-email"></i>'];

                    shuffle($icons); // تصادفی کردن آرایه

                    $randomCount = rand(1, count($icons));

                    for ($i = 0; $i < $randomCount; $i++) {
                        echo $icons[$i];
                    }
                @endphp


            </div>
        </div>
        <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit"></button>
        <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
           data-modal='{"action":"#","backurl":"#","header":"حذف پیام آماده","message":"آیا قصد دارید این پیام آماده را حذف کنید؟","btn":"حذف"}'></a>
    </div>
    <div class="footer edit">
        <div class="card-inline mt-2">
            <form class="row" action="" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                <div class="col-12">
                    <div class="input-group">
                        <label>کانال اطلاع رسانی</label>
                        <label class="btn">
                            <input type="checkbox" name="" value="">
                            پیامک
                        </label>
                        <label class="btn">
                            <input type="checkbox" name="" value="">
                            ایمیل
                        </label>
                        <label class="btn">
                            <input type="checkbox" name="" value="">
                            واتس‌آپ
                        </label>
                        <label class="btn">
                            <input type="checkbox" name="" value="">
                            تلگرام
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>عنوان پیام</label>
                        <input type="text" placeholder="تایپ کنید ...">
                    </div>
                </div>
                <div class="col-12">
                    <div class="card-table">
                        <div class="scroll w-100 p-0">
                            <div class="input-group b-0 border-radius-0">
                                <label>عنوان پیام</label>
                                <textarea class="message-textarea-{{$i}}" name="" id="" rows="3" placeholder="متن خود را بنویسید..."></textarea>
                            </div>
                        </div>
                        <div class="footer">
                            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
                            <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea-{{$i}}" data-append="#task-caller-name#" data-tooltip="نام تماس گیرنده">#task-caller-name#</div>
                            <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea-{{$i}}" data-append="#task-entity-name#" data-tooltip="محصول یا مجودیت مربوط به تسک">#task-entity-name#</div>
                            <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea-{{$i}}" data-append="#current-jalali-datetime#" data-tooltip="تاریخ کنونی به شمسی، مثال: ۱۲ خرداد ساعت ۱۵:۱۲">#current-jalali-datetime#</div>
                            <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea-{{$i}}" data-append="#user-fullname#" data-tooltip="نام کامل کاربر مرتبط با تسک">#user-fullname#</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-2 d-flex">
                    <button class="btn-primary sm me-auto">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        بروزرسانی
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
