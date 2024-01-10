<section>
    <div class="header position-relative">
        <span class="title">card-table</span>
    </div>
    <div class="content padding-x">
        <div class="row">
            <div class="col-12">
                <div class="card-table">
                    <div class="item fix">
                        <div class="header lg">
                            <i class="si-megaphone-r"></i>
                            اطلاع رسانی
                        </div>
                        <div class="t-subtitle mt-neg-10">ایجاد تاپیک جدید</div>
                        <div class="content mt-auto">
                            <label>
                                <input type="checkbox">
                                ارسال به مدرس
                            </label>
                            <span class="t-label">
                                                <input type="checkbox">
                                                ارسال به <input class="sm" type="number" style="width: 70px"> منتور فعال
                                            </span>
                        </div>
                    </div>
                    <div class="scroll">
                        <div class="item activable disable">
                            <div class="header">
                                <label>
                                    <input type="checkbox" class="switch">
                                    متن پیامک
                                </label>
                                <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                            </div>
                            <textarea name="" rows="3"> با سلام و ممنون  از سایت خوبتون . من میخواستم برنامه ای بنویسم که رویداد هایی که در چهار روز قبل و چهار روز بعد یادداشت شده هستند</textarea>
                        </div>
                        <div class="item activable disable">
                            <div class="header">
                                <label>
                                    <input type="checkbox" class="switch">
                                    متن ایمیل
                                </label>
                                <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                            </div>
                            <textarea name="" rows="3"> با سلام و ممنون  از سایت خوبتون . من میخواستم برنامه ای بنویسم که رویداد هایی که در چهار روز قبل و چهار روز بعد یادداشت شده هستند</textarea>
                        </div>
                    </div>
                    <div class="footer">
                        <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast" data-jsc="copy" data-value="{{ rand(1,100) }}">#topic</div>
                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast" data-jsc="copy" data-value="{{ rand(1,100) }}">#topic</div>
                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast" data-jsc="copy" data-value="{{ rand(1,100) }}">#topic</div>
                        <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast" data-jsc="copy" data-value="{{ rand(1,100) }}">#topic</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
