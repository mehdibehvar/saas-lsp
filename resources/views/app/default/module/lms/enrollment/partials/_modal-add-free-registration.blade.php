<div class="modal sm">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن ثبت نامی رایگان
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="" class="select-js-certificate-user">
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                </select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                <select name="" class="select-js-certificate-course">
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                </select>
            </div>
            <div class="input textarea">
                <textarea name=""></textarea>
                <label>دلیل ثبت نام رایگان را بنویسید</label>
            </div>
            <label>
                <input type="checkbox" name="" value="">
                از ثبت نام رایگان این کاربر مطمئن هستم.
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ارسال</button>
        </div>
    </div>
</div>
