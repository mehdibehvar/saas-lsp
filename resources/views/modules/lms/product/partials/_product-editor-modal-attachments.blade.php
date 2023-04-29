<div class="modal">
    <form class="card" id="item_attachments_frm">
        <input type="hidden" class="item_id_input" name="item_id" value="6968">
        <input type="hidden" name="product_spot_id" value="62b7f851f0d3cd9b80d03a5b">
        <input type="hidden" name="product_kavimo_id" value="42442">
        <input type="hidden" name="token"
               value="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1aWQiOjIzNTAwLCJyb2xlIjoidGVhY2hlciJ9.lI4aOkfv5IjFj-l5DSirkL-jXT8nancNx-jtPj7__Uw">
        <input type="hidden" name="product_id" value="60">
        <div class="header text-success">
            <i class="icon si-paperclip-r"></i>
            <span class="truncate">
                پیوست ها:
            <span class="text-secondary">ویدیوی وبینار</span>
            </span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-12">
                    <label class="ms-3" onclick="$('#ati').val('ویدیوی وبینار')">
                        <input type="radio" name="file_type" value="main_video" checked="">
                        ویدیو اصلی
                    </label>
                    <label class="ms-3" onclick="$('#ati').val('')">
                        <input type="radio" name="file_type" value="voice">
                        فایل صوتی
                    </label>
                    <label class="ms-3" onclick="$('#ati').val('')">
                        <input type="radio" name="file_type" value="attachment">
                        پیوست
                    </label>
                    <label class="ms-3" onclick="$('#ati').val('پاسخ تمرین: ویدیوی وبینار')">
                        <input type="radio" name="file_type" value="answer">
                        پاسخ تمرین
                    </label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-4">
                    <div class="input">
                        <input type="text" name="title" id="ati" value="ویدیوی وبینار" autocomplete="off">
                        <label>عنوان پیوست</label>
                    </div>
                </div>
                <div class="col-md-3 col-sm-4 col-6">
                    <input type="file" class="d-none" name="file" id="file-input">
                    <label class="btn w-100" for="file-input" id="file-label">
                        <i class="si-plus-r"></i> انتخاب فایل
                    </label>
                </div>
                <div class="col-md-3 col-sm-4 col-6">
                    <button class="btn-success w-100" id="upload-attachment-file">
                        <i class="si-export-r"></i> شروع آپلود
                    </button>
                </div>
            </div>
        </div>
        <div class="footer flex-column align-items-start px-0 pt-2 pt-sm-4">
            <span class="px-4">فایل های الصاق شده:</span>
            <table class="flex-align-item-center sm">
                <tbody>
                <tr class="text-secondary-70">
                    <td>
                        <i class="icon sm si-video-camera-r d-none d-md-inline"></i>
                        <span>آزمون سطح متوسط</span>
                        <div class="progress me-auto w-40">
                            <div class="progress-bar" style="--bg:var(--danger);width: 25%"></div>
                        </div>
                        <i class="btn-circle sm si-trash-2"></i>
                    </td>
                </tr>
                <tr class="text-secondary-70">
                    <td>
                        <i class="icon sm si-video-camera-r d-none d-md-inline"></i>
                        <span>آزمون سطح متوسط</span>
                        <div class="progress me-auto w-40">
                            <div class="progress-bar" style="--bg:var(--primary);width: 74%"></div>
                        </div>
                        <i class="btn-circle sm si-trash-2"></i>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </form>
</div>
