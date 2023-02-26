<div class="modal">
    <form class="card ajax-form" method="post" action="https://dev.7learn.com/app/product/{course-name}/chapters"
          data-after-success="refresh">
        <input type="hidden" class="item_id_input" name="item_id" value="6968">
        <div class="header">
            <i class="icon si-plus-square"></i>
            آزمون پایانی
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input">
                <input type="text" name="title">
                <label>عنوان را وارد کنید</label>
            </div>
            <div class="input-group">
                <label>آیتم های آزمون</label>
                <select class="select-js-items" multiple="" id="certificationItems" name="certificationItems[]">
                    <option value="intro" selected="">معرفی</option>
                    <option value="quiz1">آزمون سطح ساده</option>
                    <option value="quiz2">آزمون سطح متوسط</option>
                    <option value="quiz3">آزمون سطح سخت</option>
                    <option value="quiz4">آزمون سطح چالشی</option>
                    <option value="kata">کاتا سطج چالشی</option>
                    <option value="interview">مصاحبه</option>
                </select>
            </div>
            <div class="editor-box">
                <div class="editor" name="description"></div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary px-5 me-auto">افزودن</button>
        </div>
    </form>
</div>
