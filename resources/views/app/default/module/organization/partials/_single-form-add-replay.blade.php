<form class="pb-5 pe-md-5 me-lg-4 me-md-2" action="{{ route('app.organization.reply', $topic->id) }}"
      data-jsc="ajax-form" id="topic-reply-form" method="post" data-after-success="refresh" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    <textarea name="content" id="content" rows="1"></textarea>
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between mt-4">
            <div class="col-lg-4 col-sm-6 col-12 px-0 ps-2 ps-sm-0">
                <div class="input-group">
                    <label class="btn full position-relative w-100" for="attachment">
                        <i class="si-paperclip-r"></i> پیوست
                        <input type="file" name="attachment" id="attachment" class="d-none">
                    </label>
                </div>
            </div>
            <div class="col-lg-2 cil-md-3 col-sm-4 col-6 px-0 pe-2 pe-sm-0">
                <button id="btnSendReply" class="btn-primary w-100">ارسال</button>
            </div>
            <div class="col-12">
                <div class="ajax-response"></div>
            </div>
        </div>
    </div>
</form>
