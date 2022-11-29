<div class="modal">
    <form class="card ajax-form" method="post"
          action="/chapters" data-after-success="refresh">
        <input type="hidden" name="type" value="1">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن بخش <span class="d-none d-sm-inline">(در برگیرنده جلسات)</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input">
                <input type="text" name="title">
                <label>عنوان را وارد کنید</label>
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
