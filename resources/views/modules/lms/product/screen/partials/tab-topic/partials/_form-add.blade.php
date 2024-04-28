<form class="col-12 my-4 d-none form-question" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ safe_route('support.topic.store') }}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="entity_type" value="lms_product_items">
    <input type="hidden" name="entity_id" value="{{ $startItemTransformer['item']->id }}">
    <input type="hidden" name="community_id" value="{{ $startItemTransformer['product']->community_id }}">
    <div class="row">
        <div class="col-12">
            <div class="input-group">
                <label>عنوان</label>
                <input type="text" name="title" placeholder="عنوان سوال خود را وارد کنید ...">
            </div>
        </div>
        <div class="col-12">
            <textarea class="mini-editor" name="content"></textarea>
        </div>
        <div class="col-12 mb-1 mb-sm-3">
            <label>
                <input type="checkbox" class="switch" name="is_anonymous">
                ناشناس
            </label>
        </div>
        <div class="col-sm-6 mb-3 mb-sm-0">
            <label class="btn primary" for="attachment">
                <i class="si-user-circle"></i> آپلود فایل
                <input type="file" name="attachment" id="attachment" class="d-none">
            </label>
            <label class="t-subtitle me-3">حداکثر ۲ مگابایت</label>
        </div>
        <div class="col-sm-6">
            <button class="btn-primary float-start w-100 w-sm-fit" type="submit">
                ارسال
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
    </div>
</form>
