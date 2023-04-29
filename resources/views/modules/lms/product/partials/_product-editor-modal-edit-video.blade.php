<div class="modal">
    <form class="card ajax-form" method="post" action="/app/product/items/update" data-after-success="refresh">
        <input type="hidden" class="item_id_input" name="item_id" value="6968">
        <div class="header text-primary">
            <i class="icon si-plus-square"></i>
            <span class="truncate">
                ویرایش ویدیو:
            <span class="text-secondary">ویدیوی وبینار</span>
            </span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input">
                <input type="text" name="title" value="وبینار آشنایی با مسیر یادگیری ASP.NET">
                <label>عنوان آیتم</label>
            </div>
            <div class="editor-box">
                <div class="editor" name="description"></div>
            </div>
            <label>
                <input type="checkbox" class="switch" name="is_demo">
                نمایش به صورت دمو و رایگان
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary px-5 me-auto">به روز رسانی</button>
        </div>
    </form>
</div>
