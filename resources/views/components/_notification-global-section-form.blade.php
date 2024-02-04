<div class="col-12 mt-2 mb-4">
    <div class="row">
        @foreach($notificationChannels['data'] as $channel)
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked channels">
                    <p class="text">{{ $channel['to_persian'] }}</p>
                    <input class="hide" type="checkbox" name="channels[]" value="{{ $channel['value'] }}"
                        {{ isset($notificationMessage) && in_array($channel['value'], $notificationMessage->channels) ? 'checked' : '' }}>
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="col-12">
    <div class="row notifications">
        <div class="col-12">
            <div class="row">
                <div class="col-12 sms mb-3 {{ isset($notificationMessage) && in_array('sms', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_sms">محتوای پیامک</label>
                    <textarea name="content_sms" id="content_sms"
                              style="height:auto">{!! $notificationMessage->content_sms ?? '' !!}</textarea>
                </div>
                <div class="col-lg-6 col-12 mail mt-3 mb-3 {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <div class="input-group">
                        <label>عنوان ایمیل</label>
                        <input type="text" name="payload[mail_title]"
                               value="{{ $notificationMessage->payload['mail_title'] ?? null }}">
                    </div>
                </div>
                <div class="col-lg-6 col-12 mail mt-3 mb-3 {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <div class="input-group">
                        <label>قالب ایمیل</label>
                        <select class="select2" name="payload[mail_theme]">
                            <option {{ isset($notificationMessage->payload['mail_theme']) && $notificationMessage->payload['mail_theme'] === 'text' ? 'selected' : '' }}
                                    value="text">ساده</option>
                            <option {{ isset($notificationMessage->payload['mail_theme']) && $notificationMessage->payload['mail_theme'] === 'normal' ? 'selected' : '' }}
                                    value="normal">معمولی</option>
                            <option {{ isset($notificationMessage->payload['mail_theme']) && $notificationMessage->payload['mail_theme'] === 'advanced' ? 'selected' : '' }}
                                    value="advanced">پیشرفته</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 mail mb-3 {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_mail">محتوای ایمیل</label>
                    <textarea name="content_mail" style="height:auto" class="mini-editor"
                              id="content_mail">{!! $notificationMessage->content_mail ?? '' !!}</textarea>
                </div>
                <div class="col-12 telegram my-3 {{ isset($notificationMessage) && in_array('telegram', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_telegram">محتوای پیغام تلگرام</label>
                    <textarea name="content_telegram" style="height:auto"
                              id="content_telegram">{!! $notificationMessage->content_telegram ?? '' !!}</textarea>
                </div>
                <div class="col-12 app {{ isset($notificationMessage) && in_array('app', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_app">محتوای پیغام سیستم</label>
                    <textarea name="content_app" style="height:auto"
                              id="content_app">{!! $notificationMessage->content_app ?? '' !!}</textarea>
                </div>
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
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #{{ $keys }}#
            </button>
        @endforeach
    </div>
@endisset

@once
    @push('scripts')
        @include('Script::ckeditor')
        <script src="{{ Vite::asset('resources/assets/js/pages/notif-global-form.js')}}" type="module"></script>
    @endpush
@endonce
