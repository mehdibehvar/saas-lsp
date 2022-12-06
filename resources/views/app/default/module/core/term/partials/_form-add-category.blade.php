<form method="post" action="" class="list-row-simple collapse collapsed">
    <input type="hidden" name="type" value="category">
    <div class="row align-items-center">
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="name_fa">
                <label>نام فارسی</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="name_en">
                <label>english name</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="slug">
                <label>slug</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input-group">
                <label>دسته‌بندی</label>
                <select name="parent" id="">
                    <option value="">دسته مادر</option>
                    <option value=""><?=FAKER('cat_fa') ?></option>
                </select>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="input textarea">
                <textarea name="content" id=""></textarea>
                <label>توضیحات دسته بندی</label>
            </div>
        </div>
        <div class="col-md-3 col-7">
            <label><input class="switch" type="checkbox" name="is_tech"> تکنولوژی هست</label>
        </div>
        <div class="col-md-3 col-5">
            <button class="w-100 btn-success" type="submit">افزودن</button>
        </div>
    </div>
</form>
