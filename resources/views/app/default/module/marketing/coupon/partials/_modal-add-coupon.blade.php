<div class="modal lg">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            ایجاد کد تخفیف جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <label>فقط برای دوره خاص</label>
                        <select name="" id="" class="select-js-courses">
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input">
                        <input class="ltr" type="text" name="" value="<?=FAKER('coupon_code') ?>">
                        <label>کد تخفیف</label>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input">
                        <input class="ltr" type="text" name="" placeholder="به تومان">
                        <label>مبلغ تخفیف:</label>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <label>فقط کاربر خاص</label>
                        <select name="" id="" class="select-js-user">
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                            <option value=""><?=FAKER('full_name') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <label>فقط دانشجویان خاص</label>
                        <select name="" id="" class="select-js-students">
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="input">
                        <input class="ltr datepicker" type="text" name="" value="2022-10-04 23:59:59">
                        <label>تاریخ انقضا</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input">
                        <input class="ltr" type="text" name="" value="<?=FAKER('coupon_code') ?>">
                        <label>تعداد قابل استفاده</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input">
                        <input class="ltr" type="text" name="" value="<?=FAKER('coupon_code') ?>">
                        <label>حداقل مبلغ سفارش</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </div>
</div>
