<div class="modal md">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            ایجاد تقویم کاری
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-12">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>تاریخ</label>
                        <input class="ltr datepicker" type="text" name="date" value="2022-10-04 23:59:59">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>نوع موجودیت</label>
                        <select name="entity_type" id="" class="select2">
                            <option></option>
                            <option value="">دوره</option>
                            <option value="">...</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>انتخاب موجودیت</label>
                        <select name="entity_id" id="" class="select2">
                            <option></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                            <option value=""><?=FAKER('course') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>وضعیت</label>
                        <select name="status" id="" class="select2">
                            <option></option>
                            <option value="scheduled">برنامه‌ریزی شده</option>
                            <option value="in_process">درحال انجام</option>
                            <option value="done">انجام شده</option>
                            <option value="cancel">لغو شده</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <textarea class="mini-editor" name="description"></textarea>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </div>
</div>
