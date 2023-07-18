<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($notificationMessage) ?
                    route('core.notificationMessage.update', $notificationMessage->id)
                    : route('core.notificationMessage.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.notificationMessage.list') }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>رویداد</label>
                        <select name="event" id="event" data-jsc="ajax-request-onChange"
                                data-after-success="replace"
                                data-target="#notificationConditionForm"
                                data-ajax='{"route":"{{ route('core.notificationMessage.updateForm') }}"}'>
                            <option value="">انتخاب رویداد</option>
                            @foreach($events as $id => $name_fa)
                                <option
                                    value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($notificationMessage) && $notificationMessage->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>ارسال به کدام کاربر</label>
                        <select name="user_id_column" id="user_id_column">
                            <option value="">انتخاب کنید</option>
                            @isset($columns)
                                @foreach($columns as $column => $comment)
                                    <option
                                        value="{{ $column }}" {{ isset($notificationMessage) && $column == $notificationMessage->user_id_column ? 'selected' : '' }}>{{ ! empty($comment) ? $comment : $column }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
                @if(isset($conditions))
                    @foreach($conditions as $key => $condition)
                        @if(! isset($condition['input_type']))
                            @continue
                        @endif
                        <div class="col-lg-4 col-sm-6 col-12">
                            @if($condition['input_type'] == 'select')
                                <div class="input-group">
                                    <label for="{{ $key }}">{{ $condition['label'] }}</label>
                                    <select name="{{ $key }}" id="{{ $key }}">
                                        <option value="">انتخاب کنید</option>
                                        @foreach($condition['choices'] as $value => $text)
                                            <option
                                                value="{{ $value }}" {{ isset($notificationMessage->condition[$key]) && $notificationMessage->condition[$key] == $value ? 'selected' : '' }}>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <div class="input">
                                    <input type="{{ $condition['input_type'] }}" name="{{ $key }}"
                                           value="{{ $notificationMessage->condition[$key] ?? null }}">
                                    <label>{{ $condition['label'] }}</label>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notificationMessage->title ?? null }}">
                    </div>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span class="ms-3">ارسال از طریق :</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        @foreach(\App\Core\Notification\Enums\NotificationChannels::cases() as $channel)
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked channels">
                                    <p class="text">{{ $channel->toPersian() }}</p>
                                    <input class="hide" type="checkbox"
                                           {{ isset($notificationMessage) && in_array($channel->value, $notificationMessage->channels) ? 'checked' : '' }} name="channels[]"
                                           value="{{ $channel->value }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div
                    class="col-12 app {{ isset($notificationMessage) && in_array('app', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_app">محتوای پیغام سیستم</label>
                    <textarea name="content_app"
                              id="content_app">{!! $notificationMessage->content_app ?? '' !!}</textarea>
                </div>
                <div
                    class="col-lg-6 col-12 mail {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <div class="input-group">
                        <label>عنوان ایمیل</label>
                        <input type="text" name="payload[mail_title]"
                               value="{{ $notificationMessage->payload['mail_title'] ?? null }}">
                    </div>
                </div>
                <div
                    class="col-12 mail {{ isset($notificationMessage) && in_array('mail', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_mail">محتوای ایمیل</label>
                    <textarea name="content_mail"
                              id="content_mail">{!! $notificationMessage->content_mail ?? '' !!}</textarea>
                </div>
                <div
                    class="col-12 sms {{ isset($notificationMessage) && in_array('sms', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_sms">محتوای اس ام اس</label>
                    <textarea name="content_sms"
                              id="content_sms">{!! $notificationMessage->content_sms ?? '' !!}</textarea>
                </div>
                <div
                    class="col-12 telegram {{ isset($notificationMessage) && in_array('telegram', $notificationMessage->channels) ? '' : 'd-none' }}">
                    <label for="content_telegram">محتوای پیغام تلگرام</label>
                    <textarea name="content_telegram"
                              id="content_telegram">{!! $notificationMessage->content_telegram ?? '' !!}</textarea>
                </div>
                @isset($customVariableKeys)
                    <p>شما می توانید از متغیرهای زیر در محتوای نوتیفیکیشن و یا عنوان ایمیل استفاده کنید:</p>
                    <div class="col-12 vars ltr">
                        @foreach($customVariableKeys as $keys)
                            <button onclick="copy('#{{ $keys }}#')" class="ms-2 d-inline-block t-subtitle mb-2"
                                    data-tooltip="برای کپی کلیک کنید"
                                    type="button">
                                #{{ $keys }}#
                            </button>
                        @endforeach
                    </div>
                @endisset
                <div class="col-lg-10 col-sm-8 col-12">
                    <label>
                        <input class="switch"
                               {{ isset($notificationMessage) && $notificationMessage->is_active ? 'checked' : '' }} type="checkbox"
                               name="is_active">
                        وضعیت فعال
                    </label>
                </div>
                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>

</form>
<script>
    const copy = (text) => {
        if (navigator.clipboard) {
            return navigator.clipboard.writeText(text);
        } else {
            const copyableText = document.createElement("textarea");
            copyableText.textContent = text;
            copyableText.style.position = "absolute";
            copyableText.style.left = "-9999px";
            document.body.appendChild(copyableText);
            copyableText.select();
            document.execCommand("copy");
            document.body.removeChild(copyableText);
        }
    };
</script>
