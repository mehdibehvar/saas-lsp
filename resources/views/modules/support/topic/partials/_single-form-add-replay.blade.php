<form class="pb-5 pe-md-5 me-lg-4 me-md-2" action="{{ safe_route('support.topic.reply', $topic->id) }}"
      data-jsc="ajax-form" id="topic-reply-form" method="post" data-after-success="refresh" enctype="multipart/form-data">
    @csrf
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

    <textarea class="mini-editor" name="content" id="content"
              data-unique_id="{{ $uniqueId }}" rows="1"></textarea>
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between mt-4">
            <div class="col-lg-4 col-sm-6 col-12 px-0 ps-2 ps-sm-0" id="app">
                <v-uploader
                :simple-uploader="true"
                unique-id="{{ $uniqueId }}"
                uploader-text="پیوست"
                collection-name="support"
                 >
               </v-uploader>
            </div>
            <div class="col-lg-2 cil-md-3 col-sm-4 col-6 px-0 pe-2 pe-sm-0">
                <button id="btnSendReply" class="btn-primary w-100">ارسال</button>
            </div>
        </div>
    </div>
</form>
