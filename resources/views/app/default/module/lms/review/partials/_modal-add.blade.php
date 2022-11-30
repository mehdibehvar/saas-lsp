<div class="modal">
    <form class="card ajax-form" method="post" action="/app/review/add" data-after-success="refresh">
        <div class="header">
            <i class="icon si-plus-square"></i>
            ثبت ریویوی جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">کاربر</label>
                        <select name="" id="" class="select-js-user">
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">دوره</label>
                        <select name="" id="" class="select-js-courses">
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">امتیاز</label>
                        <select name="rate">
                            <option value="" selected="selected">انتخاب کنید ...</option>
                            <option value="1">۱ - شاکی ناجور</option>
                            <option value="2">۲ - شاکی</option>
                            <option value="3">۳ - خیلی ناراضی</option>
                            <option value="4">۴ - ناراضی</option>
                            <option value="5">۵ - خنثی</option>
                            <option value="6">۶ - خنثی</option>
                            <option value="7">۷ - نیمه راضی</option>
                            <option value="8">۸ - راضی</option>
                            <option value="9">۹ - پروموتر</option>
                            <option value="10">۱۰ - پروموتر</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input textarea">
                        <textarea name="comment" rows="2"></textarea>
                        <label>توضیحات درخواست کاربر را بنویسید</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-group">
                        <input type="text" class="ltr" name="audio_url" value="" placeholder="فایل صوتی ریویو">
                        <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-group">
                        <input type="text" class="ltr" name="video_url" value="" placeholder="فایل ویدیویی ریویو">
                        <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </form>
</div>
