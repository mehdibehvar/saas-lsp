<form class="col-12 my-4 d-none form-question" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ safe_route('support.topic.store') }}">
    @csrf
    
    @php
        $unique_id = create_unique_id();
    @endphp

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
            <textarea class="mini-editor" name="content"
                      data-et="{{ $startItemTransformer['item']->getMorphClass() }}"
                      data-ei="{{ $startItemTransformer['item']->id }}"></textarea>
        </div>
        <div class="col-12 mb-1 mb-sm-3">
            <label>
                <input type="checkbox" class="switch" name="is_anonymous">
                ناشناس
            </label>
        </div>
        <div class="col-sm-6 d-flex align-items-center mb-3 mb-sm-0" id="app">
            <v-uploader :simple-uploader="true"
            unique-id="{{ $unique_id }}"
            collection-name="support"
            :max-file-size="2"
            uploader-text="آپلود فایل">
            </v-uploader>
            <input type="hidden" name="unique_id" value="{{ $unique_id }}">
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
