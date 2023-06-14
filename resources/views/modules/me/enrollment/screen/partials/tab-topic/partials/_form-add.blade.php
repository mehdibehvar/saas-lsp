<form action="" class="col-12 my-4 d-none form-question">
    <div class="row">
        <div class="col-12">
            <div class="input-group">
                <label>عنوان</label>
                <input type="text" name="title" placeholder="عنوان سوال خود را وارد کنید ...">
            </div>
        </div>
        <div class="col-12">
            <textarea class="mini-editor" name="description"></textarea>
        </div>
        <div class="col-12 mb-3">
            <label>
                <input type="checkbox" class="switch" name="is_anonymous">
                ناشناس
            </label>
        </div>
        <div class="col-lg-6">
            <label class="btn primary" for="file-image">
                <i class="si-user-circle"></i> آپلود فایل
                <input type="file" name="image" id="file-image" class="d-none">
            </label>
            <label class="t-subtitle me-3">حداکثر ۲ مگابایت</label>
        </div>
        <div class="col-lg-6">
            <button class="btn-primary float-start" type="submit">
                ارسال
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
    </div>
</form>
