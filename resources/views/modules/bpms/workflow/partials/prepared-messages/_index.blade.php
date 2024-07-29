<div class="tab-content {{ isset($tab) && $tab == 'landing' ? 'active' : '' }}">
    <div class="padding-x pt-0 pt-md-5">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="message-form-parent list-row-simple bg-secondary-3 m-0 mb-5 d-none">
                        <form
                            action=""
                            method="post"
                            data-jsc="ajax-form"
                            data-after-success="refresh"
                            class="row"
                        >
                            @csrf

                            <div class="col-12">
                                <div class="input-group bg-white">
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
                                            <textarea class="message-textarea" name="" id="" rows="3" placeholder="متن خود را بنویسید..."></textarea>
                                        </div>
                                    </div>
                                    <div class="footer">
                                        <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
                                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea" data-append="#task-caller-name#" data-tooltip="نام تماس گیرنده">#task-caller-name#</div>
                                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea" data-append="#task-entity-name#" data-tooltip="محصول یا مجودیت مربوط به تسک">#task-entity-name#</div>
                                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea" data-append="#current-jalali-datetime#" data-tooltip="تاریخ کنونی به شمسی، مثال: ۱۲ خرداد ساعت ۱۵:۱۲">#current-jalali-datetime#</div>
                                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer" data-jsc="append-value" data-target=".message-textarea" data-append="#user-fullname#" data-tooltip="نام کامل کاربر مرتبط با تسک">#user-fullname#</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-4 d-flex">
                                <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                            </div>
                        </form>
                    </div>
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="line-separator first mt-0">
                                {{ rand(7,30) }} پیام آماده
                                <button class="btn-success sm me-auto" onclick="$('.message-form-parent').toggleClass('d-none');$(this).children('.children').toggleClass('d-none');$(this).toggleClass('btn btn-success')">
                                    <i class="children si-plus-r"></i>
                                    <i class="children si-cross-r d-none"></i>
                                    <span class="children">افزودن</span>
                                    <span class="children d-none">بستن فرم</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            @for($i=0;$i<=rand(15,30);$i++)
                                @relativeInclude('partials._prepared-message-item')
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

