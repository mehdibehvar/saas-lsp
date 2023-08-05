<div class="col-12 mt-2 mb-4">
    <div class="row">
        @foreach(\App\Core\Notification\Enums\NotificationChannels::cases() as $channel)
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked channels">
                    <p class="text">{{ $channel->toPersian() }}</p>
                    <input class="hide" type="checkbox"
                           {{ isset($notificationMessage) && in_array($channel->value, $notificationMessage->channels) ? 'checked' : '' }}
                           name="channels[]" value="{{ $channel->value }}">
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="col-12">
    <div class="row notifications">
        @isset($hasMessageTemplete)
            <div class="col-xxl-3 col-md-5 d-none template-message">
                <label class="fw-500 mb-1">چه پیامی ارسال می‌کنید؟</label>
                <div class="list">
                    <label><input name="m" type="radio" data-target="" data-message="با خرید از ما به سعادت برسید" value="">خرید</label>
                    <label><input name="m" type="radio" data-target="" data-message="ما جوری می فروشیم که جیبت خالی نشه" value="">فروش</label>
                    <label><input name="m" type="radio" data-target="" data-message="آهای آهای بیا مطلعت کنم." value="">اطلاع رسانی</label>
                </div>
            </div>
        @endif
        <div class="{{ isset($hasMessageTemplete) ? 'col-xxl-9 col-md-7' : 'col-12' }}">
            <div class="col-12 app {{ isset($notificationMessage) && in_array('app', $notificationMessage->channels) ? '' : 'd-none' }}">
                <label for="content_app">محتوای پیغام سیستم</label>
                <textarea name="content_app" style="height:auto" id="content_app">{!! $notificationMessage->content_app ?? '' !!}</textarea>
            </div>
            <div class="col-lg-6 col-12 mail mb-3 {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                <div class="input-group">
                    <label>عنوان ایمیل</label>
                    <input type="text" name="mail_title" value="{{ $notificationMessage->payload['mail_title'] ?? null }}">
                </div>
            </div>
            <div class="col-12 mail {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                <label for="content_mail">محتوای ایمیل</label>
                <textarea name="content_mail" style="height:auto"
                          id="content_mail">{!! $notificationMessage->content_mail ?? '' !!}</textarea>
            </div>
            <div class="col-12 sms {{ isset($notificationMessage) && in_array('sms', $notificationMessage->channels) ? '' : 'd-none' }}">
                <label for="content_sms">محتوای اس ام اس</label>
                <textarea name="content_sms" id="content_sms" style="height:auto">{!! $notificationMessage->content_sms ?? '' !!}</textarea>
            </div>
            <div class="col-12 telegram {{ isset($notificationMessage) && in_array('telegram', $notificationMessage->channels) ? '' : 'd-none' }}">
                <label for="content_telegram">محتوای پیغام تلگرام</label>
                <textarea name="content_telegram" style="height:auto"
                          id="content_telegram">{!! $notificationMessage->content_telegram ?? '' !!}</textarea>
            </div>
        </div>
    </div>
</div>
@isset($customVariableKeys)
    <p>شما می توانید از متغیرهای زیر در محتوای نوتیفیکیشن و یا عنوان ایمیل استفاده کنید:</p>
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

@once
    @push('scripts')
        <script>
            $(document).on('change', '.channels input[type=checkbox]', function () {
                let _this = $(this);

                if (this.checked == true) {
                    $('.template-message').removeClass('d-none');
                    $('.template-message input').each(function (index, elm) {
                        $(elm).attr('data-target', _this.val())
                    })
                    $('.' + _this.val()).removeClass('d-none');
                } else {
                    $('.' + _this.val()).addClass('d-none');
                }
            });

            $(document).on('click', '.template-message input', function () {
                let _this = $(this),
                    target = _this.data('target')

                $('.notifications .'+target+' textarea').val(_this.data('message'))
            })
        </script>
    @endpush
@endonce
