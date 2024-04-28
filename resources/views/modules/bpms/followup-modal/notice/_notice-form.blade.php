<form class="message-form content d-none" method="POST"
      action="{{ safe_route('bpms.workflow.followup.sendMessage', $task->id) }}"
      data-jsc="ajax-form" data-after-success="closure" data-fn="reloadCurrentTask" data-tab="notices">
    @csrf

    <div class="col-12 mt-2 mb-4">
        <div class="row">
            <div class="col-xxl-2-5 col-sm-4 col-6">
                <div class="card-checked channel flex-row justify-content-start gap-2">
                    <i class="si-smartphone-r icon"></i>
                    <p class="text">پیامک</p>
                    <input class="hide" type="radio" name="channel" value="sms" data-text_btn="ارسال پیامک">
                </div>
            </div>
            <div class="col-xxl-2-5 col-sm-4 col-6">
                <div class="card-checked channel flex-row justify-content-start gap-2">
                    <i class="si-email-r icon"></i>
                    <p class="text">ایمیل</p>
                    <input class="hide" type="radio" name="channel" value="email" data-text_btn="ارسال ایمیل">
                </div>
            </div>
            <div class="col-xxl-2-5 col-sm-4 col-6">
                <div class="card-checked channel flex-row justify-content-start gap-2">
                    <i class="si-telegram icon"></i>
                    <p class="text">تلگرام</p>
                    <input class="hide" type="radio" name="channel" value="telegram" data-text_btn="ارسال پیام در تلگرام">
                </div>
            </div>
            <div class="col-xxl-2-5 col-sm-4 col-6">
                <div class="card-checked channel flex-row justify-content-start gap-2">
                    <i class="si-whatsapp icon"></i>
                    <p class="text">واتساپ</p>
                    <input class="hide" type="radio" name="channel" value="whatsapp" data-text_btn="ارسال پیام در واتساپ">
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="row notifications">
            <div class="col-xxl-3 col-md-5 d-none template-message">
                <label class="fw-500 mb-1">چه پیامی ارسال می‌کنید؟</label>
                <div class="list">
                    <label><input name="m" type="radio" data-target=""
                                  data-message="با خرید از ما به سعادت برسید" value="">خرید</label>
                    <label><input name="m" type="radio" data-target=""
                                  data-message="ما جوری می فروشیم که جیبت خالی نشه" value="">فروش</label>
                    <label><input name="m" type="radio" data-target=""
                                  data-message="آهای آهای بیا مطلعت کنم." value="">اطلاع رسانی</label>
                </div>
            </div>
            <div class="col-xxl-9 col-md-7">
                <div class="col-lg-6 col-12 provider d-none email mb-3">
                    <div class="input-group">
                        <label>عنوان ایمیل</label>
                        <input type="text" name="email_title" value="">
                    </div>
                </div>
                <div class="col-12 provider d-none whatsapp email sms telegram">
                    <label for="content">پیغام</label>
                    <textarea name="content" style="height:auto" id="content"></textarea>
                </div>
            </div>
        </div>
    </div>

    @php($customVariableKeys = ['user.id', 'user.display_name', 'user.email', 'user.mobile'])
    @isset($customVariableKeys)
        <div class="col-12">
            <p class="fw-700 mb-2 mt-4">شما می توانید از متغیرهای زیر در محتوای نوتیفیکیشن و یا عنوان ایمیل استفاده کنید:</p>
        </div>
        <div class="col-12 vars ltr">
            @foreach($customVariableKeys as $keys)
                <button data-jsc="copy" data-value="#{{ $keys }}#"
                        class="{{ !$loop->first ? 'ms-1' : '' }} d-inline-block t-subtitle mb-2 px-2"
                        data-tooltip="برای کپی کلیک کنید"
                        type="button">
                    #{{ $keys }}#
                </button>
            @endforeach
        </div>
    @endisset

    <div class="col-12 mt-4 d-flex">
        <button class="btn-success sm px-5 me-auto">ارسال</button>
    </div>

    <div class="col-12">
        <div class="line-separator first p-0 mt-0"></div>
    </div>

</form>

<script type="module">
    $(document).on('change', '.channel input[type=radio]', function () {
        let _this = $(this);

        if (this.checked == true) {
            $('.template-message').removeClass('d-none');
            $('.notifications .provider').addClass('d-none')
            $('.notifications .' + _this.val()).removeClass('d-none');
        }

        $('button.btn-success').text(_this.data('text_btn'));
    });

    $(document).on('click', '.template-message input', function () {
        $('.notifications .provider textarea').val($(this).data('message'))
    })
</script>
