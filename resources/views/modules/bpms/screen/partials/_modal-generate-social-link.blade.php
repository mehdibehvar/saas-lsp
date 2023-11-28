<form class="modal sm" id="modal-generate-social-link">
    <div class="card">
        <div class="header">
            لینک مخصوص فرم
        </div>

        <div>
            <div class="input-group">
                <label>پلتفرم اشتراک گذاری</label>
                <div class="card-checked no-after" data-tooltip="اینستاگرام">
                    <i class="icon si-instagram text-gradient" style="--gradient: linear-gradient(115deg, rgb(249, 206, 52), rgb(238, 42, 123), rgb(98, 40, 215))"></i>
                    <input class="hide" type="radio" name="socialLink" value="">
                </div>
                <div class="card-checked no-after" data-tooltip="واتس‌اپ">
                    <i class="icon si-whatsapp  " style="color: var(--success);"></i>
                    <input class="hide" type="radio" name="socialLink" value="">
                </div>
                <div class="card-checked no-after" data-tooltip="تلگرام">
                    <i class="icon si-telegram" style="color: #129aeb;"></i>
                    <input class="hide" type="radio" name="socialLink" value="">
                </div>
                <div class="card-checked no-after" data-tooltip="پیامک">
                    <i class="icon si-comment-text" style="color:#ebab12"></i>
                    <input class="hide" type="radio" name="socialLink" value="">
                </div>
                <div class="card-checked no-after" data-tooltip="ایمیل">
                    <i class="icon si-email" style="color:var(--secondary-60)"></i>
                    <input class="hide" type="radio" name="socialLink" value="">
                </div>
            </div>
            <div class="row d-none">
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-instagram " style="color: #c32aa3;"></i>
                       <input class="hide" type="radio" name="socialLink" value="">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-whatsapp  " style="color: #25d366;"></i>
                       <input class="hide" type="radio" name="socialLink" value="">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-telegram" style="color: #0088cc;"></i>
                       <input class="hide" type="radio" name="socialLink" value="">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-comment-text" style="color:#fbbc05"></i>
                       <input class="hide" type="radio" name="socialLink" value="">
                   </div>
               </div>
               <div class="col">
                   <div class="card-checked no-after">
                       <i class="icon si-email" style="color:#4285f4"></i>
                       <input class="hide" type="radio" name="socialLink" value="">
                   </div>
               </div>
            </div>
            <div class="input-group">
                <label>پیگیری کننده</label>
                <select name="" class="select2_user_with_avatar"></select>
            </div>
            <div class="input-group">
                <label>محصول:</label>
                <select name="" class="select2_product_with_icon">
                </select>
            </div>

        </div>
        <div class="footer">
            <button class="btn-success w-100" data-jsc="copy" data-value="" onclick="showToast()">
                <i class="si-copy-r"></i>کپی کردن لینک
            </button>
            <span class="toast-top-left success toast-success" id="toast-link">
                <i class="si-check-r"></i>
                با موفقیت کپی شد
            </span>

        </div>
    </div>
</form>
