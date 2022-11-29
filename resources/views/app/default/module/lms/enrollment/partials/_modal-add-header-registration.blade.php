<div class="modal sm">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن ثبت نام سرفصلی
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="" class="select-js-chapter-user">
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                </select>
            </div>
            <div class="input-group">
                <label>سرفصل</label>
                <select name="" class="select-js-chapter-index">
                    <option value=""></option>
                </select>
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
