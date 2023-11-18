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

@push('footer')
    <script type="module">

        function showToast() {
            $('#toast-link').addClass('active')
            setTimeout(function(){
                $('#toast-link').removeClass('active')
            }, 1500);
        }

        $(document).ready(function () {
            var data_select2_user_with_avatar = [
                    @for($i=0;$i<=20;$i++)
                        <?php
                        $full_name = FAKER('full_name');
                        $avatar = $i+1;
                        ?>
                {
                    id: {{ $i+1 }},
                    selection: '<div class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                    result: '<div class="select2-custom-option"> <img class="avatar" src="{{ asset('img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                    text: '{{ $full_name }}'
                },
                @endfor
            ];
            $(".select2_user_with_avatar").select2({
                data: data_select2_user_with_avatar,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })

            var data_select2_product_with_icon = [
                    @for($i=0;$i<=4;$i++)
                        <?php
                        $product = FAKER('course');
                        $icon = $i+1;
                        ?>
                {
                    id: {{ $i+1 }},
                    selection: '<div class="select2-custom-option"> <img class="avatar br-0" src="{{ asset('img/demo/language/'.$icon.'.svg') }}"> {{ $product }}</div>',
                    result: '<div class="select2-custom-option"> <img class="avatar br-0" src="{{ asset('img/demo/language/'.$icon.'.svg') }}"> {{ $product }}</div>',
                    text: '{{ $product }}'
                },
                @endfor
            ];
            $(".select2_product_with_icon").select2({
                data: data_select2_product_with_icon,
                escapeMarkup: function(markup) {
                    return markup;
                },
                templateResult: function(data) {
                    return data.result;
                },
                templateSelection: function(data) {
                    return data.selection;
                }
            })

        })
    </script>
@endpush
