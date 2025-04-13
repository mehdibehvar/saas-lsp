<form class="modal sm" id="modal-generate-social-link">
    <input type="hidden" name="slug" value="{{ $workflow->name_en }}">
    <div class="card">
        <div class="header">
            لینک مخصوص فرم
        </div>

        <div>
            <div class="input-group">
                <label>پلتفرم اشتراک گذاری</label>
                <div class="card-checked no-after" data-tooltip="اینستاگرام">
                    <i class="icon si-instagram text-gradient" style="--gradient: linear-gradient(115deg, rgb(249, 206, 52), rgb(238, 42, 123), rgb(98, 40, 215))"></i>
                    <input class="hide" type="radio" name="source" value="اینستاگرام">
                </div>
                <div class="card-checked no-after" data-tooltip="واتساپ">
                    <i class="icon si-whatsapp  " style="color: var(--success);"></i>
                    <input class="hide" type="radio" name="source" value="واتساپ">
                </div>
                <div class="card-checked no-after" data-tooltip="تلگرام">
                    <i class="icon si-telegram" style="color: #129aeb;"></i>
                    <input class="hide" type="radio" name="source" value="تلگرام">
                </div>
                <div class="card-checked no-after" data-tooltip="پیامک">
                    <i class="icon si-comment-text" style="color:#ebab12"></i>
                    <input class="hide" type="radio" name="source" value="پیامک">
                </div>
                <div class="card-checked no-after" data-tooltip="ایمیل">
                    <i class="icon si-email" style="color:var(--secondary-60)"></i>
                    <input class="hide" type="radio" name="source" value="ایمیل">
                </div>
            </div>
            <div class="row d-none">
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-instagram " style="color: #c32aa3;"></i>
                       <input class="hide" type="radio" name="source" value="اینستاگرام">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-whatsapp  " style="color: #25d366;"></i>
                       <input class="hide" type="radio" name="source" value="واتساپ">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-telegram" style="color: #0088cc;"></i>
                       <input class="hide" type="radio" name="source" value="تلگرام">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-comment-text" style="color:#fbbc05"></i>
                       <input class="hide" type="radio" name="source" value="پیامک">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-email" style="color:#4285f4"></i>
                       <input class="hide" type="radio" name="source" value="ایمیل">
                   </div>
               </div>
            </div>
            <div class="input-group">
                <label>پیگیری کننده</label>
                <select name="owner" class="select2-template" data-template="simple-users"
                        data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}">
                    @if(in_array(auth()->id(), $workflow->ownerCandidates->pluck('id')->toArray()))
                        <option value="{{ auth()->id() }}" selected>{{ auth()->user()->full_name }}</option>
                    @endif
                </select>
            </div>
            <div class="input-group">
                <label>انتخاب محصول:</label>
                <select class="select2-standard" name="ei"
                        data-ajax-url="{{ safe_route('lms.product.getForSelect') }}">
                </select>
                <input type="hidden" name="et" value="lms_products">
            </div>

        </div>
        <div class="footer">
            <button disabled class="btn-success w-100" data-jsc="copy" data-value="">
                <i class="si-copy-r"></i>کپی کردن لینک
            </button>
            <span class="toast-top-left success toast-success" id="toast-link">
                <i class="si-check-r"></i>
                با موفقیت کپی شد
            </span>

        </div>
    </div>
</form>
