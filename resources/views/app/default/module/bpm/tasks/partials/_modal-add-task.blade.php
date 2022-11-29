<div class="modal lg">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            ایجاد تسک جدید فروش
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-12">
                    <label class="ms-5">شروع تماس:</label>
                    <label class="ms-3" style="color:#08b147"><input type="radio" name="actionType" value="5"> واتساپ</label>
                    <label class="ms-3" style="color:#e40c73"><input type="radio" name="actionType" value="4"> اینستاگرام</label>
                    <label class="ms-3" style="color:#0ca2e4"><input type="radio" name="actionType" value="6"> تلگرام</label>
                    <label class="ms-3" style="color:#2a568c"><input type="radio" name="actionType" value="7"> لینکدین</label>
                    <label class="ms-3" style="color:#333333"><input type="radio" name="actionType" value="1"> تلفن</label>
                    <label style="color:#555"><input type="radio" name="actionType" value="8"> سایت سون لرن</label>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>دوره</label>
                        <select name="" class="select-js-new-task-modal-course">
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-group">
                        <label class="min-w-fit">مسئول پیگیری:</label>
                        <select name="owner">
                            <option value="101635">علی تحقیقی</option>
                            <option value="84018">سیدعلیرضا جعفری</option>
                            <option value="72793">امیر صالحی</option>
                            <option value="89844">آرش فروغی</option>
                            <option value="106634">فرزان</option>
                            <option value="76535">فائقه نامور</option>
                            <option value="84483">حدیث پناهی</option>
                            <option value="98914">حامد نعیمایی</option>
                            <option value="66212">حمیدرضا مالمیر</option>
                            <option value="87235">حسین رمضان پور</option>
                            <option value="2710">کیوان علی محمدی</option>
                            <option value="5510">لقمان آوند</option>
                            <option value="49225">مجید زادگی</option>
                            <option value="105756">ملیکه احقاقی</option>
                            <option value="106340">مسیح امید</option>
                            <option value="100427">مسعود آقایی</option>
                            <option value="58869">مسعود کاویانی</option>
                            <option value="6184">مهرداد دادخواه</option>
                            <option value="12988">مهرداد سامی</option>
                            <option value="103128">مهرسا شرع الاسلام</option>
                            <option value="105866">مهدی کریمی</option>
                            <option value="23500" selected="">میلاد بسحاق</option>
                            <option value="40674">میلاد میرزایی</option>
                            <option value="81863">محمد گازری</option>
                            <option value="99500">محمد هوشدار</option>
                            <option value="99492">محمد نوروزی</option>
                            <option value="71370">محسن موحد</option>
                            <option value="85994">Mohsen Zamani</option>
                            <option value="63902">مجتبی سوری</option>
                            <option value="100153">محمدرضا بحری</option>
                            <option value="76570">نازنین کریمی مقدم</option>
                            <option value="106955">محمدرضا نظیف</option>
                            <option value="99027">نیایش ملکی</option>
                            <option value="99644">پورشاد شاددل</option>
                            <option value="72475">پوریا محمدرضایی</option>
                            <option value="74120">ریحانه یزدانی</option>
                            <option value="94734">سیدمحمدجواد تقوی</option>
                            <option value="98911">سعید جنتی</option>
                            <option value="44716">سعید شاهینی</option>
                            <option value="107171">سینا تهرانی</option>
                            <option value="105754">سالار سیدی</option>
                            <option value="82452">سپهر نامدار</option>
                            <option value="98915">محمدرضا میرزایی</option>
                            <option value="85686">سیمین فیاض بخش</option>
                            <option value="105296">سروش کاویانی</option>
                            <option value="105894">طاده الکسانی</option>
                            <option value="6917">وحید صالحی</option>
                            <option value="21">زهرا قرائت</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="fullname">
                        <label>نام کاربر</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="mobile" class="ltr">
                        <label>موبایل</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="email ltr">
                        <label>ایمیل</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input textarea">
                        <textarea name="result" rows="2"></textarea>
                        <label>توضیحات تماس و پیگیری کاربر را با دقت و کامل بنویسید</label>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <label class="ms-5">نیاز به پیگیری مجدد دارد؟</label>
                    <label class="ms-3"><input type="radio" name="need_tracking" value="1"> بله</label>
                    <label><input type="radio" name="need_tracking" value="0"> خیر</label>
                </div>
                <div class="col-md-6">
                    <div class="input">
                        <label>تاریخ پیگیری بعدی</label>
                        <input type="text" name="next_action_date" class="datepicker ltr">
                    </div>
                    <div class="input-group">
                        <label>دلیل پایان مذاکره؟ </label>
                        <select name="failure_reason">
                            <option value="">انتخاب کنید</option>
                            <option value="PRICE">مربوط به قیمت</option>
                            <option value="CANCLED">انصراف از ثبت نام</option>
                            <option value="NO_TIME">نداشتن زمان کافی برای یادگیری</option>
                            <option value="ANOTHER_COURSE">تهیه کردن یک دوره دیگر</option>
                            <option value="USER_UNAVAILABLE">عدم پاسخگویی کاربر</option>
                            <option value="NO_CHAPTER_SALES">نبودن فروش سرفصلی</option>
                            <option value="BAD_EXPERIENCE">تجربه بد قبلی</option>
                            <option value="PRODUCT_NOT_EXIST">موجود نبودن محصول</option>
                            <option value="PREFER_ONSITE_COURSE">دوره حضوری را ترجیح می دهند</option>
                            <option value="OTHER">بقیه موارد</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary px-5 me-auto">انجام</button>
        </div>
    </div>
</div>
