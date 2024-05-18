<form class="pb-5 pe-md-5 me-lg-4 me-md-2" action="{{ safe_route('support.topic.reply', $topic->id) }}"
      data-jsc="ajax-form" id="topic-reply-form" method="post" data-after-success="refresh" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

    <textarea class="mini-editor" name="content" id="content" rows="1"></textarea>
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between mt-4">
            <div class="col-lg-4 col-sm-6 col-12 px-0 ps-2 ps-sm-0" id="app">
                <v-uploader 
                :simple-uploader="true"
                :has-drop-zone="false" 
                entity-type="support_topics"
                 entity-id="{{$topic->id}}"
                 uploader-text="پیوست"
                 >
               </v-uploader>
            </div>
            <div class="col-lg-2 cil-md-3 col-sm-4 col-6 px-0 pe-2 pe-sm-0">
                <button id="btnSendReply" class="btn-primary w-100">ارسال</button>
            </div>
        </div>
    </div>
</form>
