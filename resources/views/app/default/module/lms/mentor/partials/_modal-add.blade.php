<div class="modal sm">
    <form class="card ajax-form" method="post" action="/app/mentors" data-after-success="refresh">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن منتور
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="" id="" class="select-js-user">
                    <option value=""><?=FAKER('full_name') ?></option>
                    <option value=""><?=FAKER('full_name') ?></option>
                    <option value=""><?=FAKER('full_name') ?></option>
                    <option value=""><?=FAKER('full_name') ?></option>
                </select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                <select name="" id="" class="select-js-courses">
                    <option value=""><?=FAKER('course') ?></option>
                    <option value=""><?=FAKER('course') ?></option>
                    <option value=""><?=FAKER('course') ?></option>
                    <option value=""><?=FAKER('course') ?></option>
                </select>
            </div>
            <div class="input-group">
                <label>سطح مانیتورینگ</label>
                <select name="" id="" class="select-js-level">
                    <option>Junior</option>
                    <option>Medior</option>
                    <option>Senior</option>
                </select>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <label>دستیار استاد هست؟</label>
                </div>
                <div class="col-sm-6 d-flex align-items-center">
                    <label class="ms-4">
                        <input type="radio" name="is_assistant" value="0" checked="checked"> خیر
                    </label>
                    <label>
                        <input type="radio" name="is_assistant" value="1"> بله
                    </label>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </form>
</div>
