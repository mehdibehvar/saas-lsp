<div class="modal sm">
    <div class="card">
        <div class="header">
            <i class="icon si-emotion-sad"></i>
            ارسال لینک ثبت بازگشت وجه <span class="d-none d-sm-inline position-relative end-neg-8">به کاربر</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="" class="select2">
                    <option></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                    <option value=""><?=FAKER('full_name')?></option>
                </select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                <select name="" class="select2">
                    <option></option>
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                    <option value=""><?=FAKER('course')?></option>
                </select>
            </div>

            <label>
                <input type="checkbox" name="" value="">
                از ارسال لینک درخواست بازگشت وجه به کاربر مطمئن هستم
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </div>
</div>
