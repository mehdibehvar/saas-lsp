<div class="col-12 mt-2 mb-4">
    <div class="row">
        @foreach ($notificationChannels as $channel)
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked channels">
                    <p class="text">{{ $channel['to_persian'] }}</p>
                    <input class="hide" type="checkbox" name="channels[]" value="{{ $channel['value'] }}"
                        {{ isset($notification) && in_array($channel['value'], $notification->channels) ? 'checked' : '' }}>
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="col-12">
    <div class="row channels-notifications">
        <div class="col-12">
            <div class="row">
            @php($uniqueId = create_unique_id())
            <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
                <div
                    class="col-lg-6 col-12 email mt-3 mb-3 {{ isset($notification) && in_array('email', $notification->channels) ? '' : 'd-none' }}">
                    <div class="input-group">
                        <label>عنوان ایمیل</label>
                        <input type="text" name="payload[mail_title]"
                            value="{{ $notification->mail_title ?? null }}">
                    </div>
                </div>
                <div
                    class="col-lg-6 col-12 email mt-3 mb-3 {{ isset($notification) && in_array('email', $notification->channels) ? '' : 'd-none' }}">
                    <div class="input-group">
                        <label>قالب ایمیل</label>
                        <select class="select2" name="payload[mail_theme]">
                            @foreach ($mailThemes as $theme)
                                <option
                                    {{ isset($notification->mail_theme) && $notification->mail_theme === $theme['value'] ? 'selected' : '' }}
                                    value="{{ $theme['value'] }}">{{ $theme['to_persian'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div
                    class="col-12 email mb-3 {{ isset($notification) && in_array('email', $notification->channels) ? '' : 'd-none' }}">
                    <label>محتوای ایمیل</label>
                    <textarea name="content_mail" style="height:auto"
                        @if (isset($notification) && $notification instanceof \stdClass) data-et="{{ $notification->morphClass }}" data-ei="{{ $notification->id }}"
                              @elseif(isset($notification))
                                  data-et="{{ $notification->getMorphClass() }}" data-ei="{{ $notification->id }}"
                              @else
                                  data-unique_id="{{ $uniqueId }}" @endif
                        class="mini-editor">{!! $notification->content_mail ?? '' !!}</textarea>
                </div>
                <div
                    class="col-12 sms mb-3 {{ isset($notification) && in_array('sms', $notification->channels) ? '' : 'd-none' }}">
                    <label>محتوای پیامک</label>
                    <textarea name="content_sms" style="height:auto">{!! $notification->content_sms ?? '' !!}</textarea>
                </div>
                <div
                    class="col-12 telegram my-3 {{ isset($notification) && in_array('telegram', $notification->channels) ? '' : 'd-none' }}">
                    <label>محتوای پیغام تلگرام</label>
                    <textarea name="content_telegram" class="mini-editor"
                        @if (isset($notification) && $notification instanceof \stdClass) data-et="{{ $notification->morphClass }}" data-ei="{{ $notification->id }}"
                              @elseif(isset($notification))
                                  data-et="{{ $notification->getMorphClass() }}" data-ei="{{ $notification->id }}"
                              @else
                                  data-unique_id="{{ $uniqueId }}" @endif
                        style="height:auto">{!! $notification->content_telegram ?? '' !!}</textarea>
                </div>
                <div
                    class="col-12 inapp {{ isset($notification) && in_array('inapp', $notification->channels) ? '' : 'd-none' }}">
                    <label>محتوای پیغام سیستم</label>
                    <textarea name="content_app" class="mini-editor"
                        @if (isset($notification) && $notification instanceof \stdClass) data-et="{{ $notification->morphClass }}" data-ei="{{ $notification->id }}"
                              @elseif(isset($notification))
                                  data-et="{{ $notification->getMorphClass() }}" data-ei="{{ $notification->id }}"
                              @else
                                  data-unique_id="{{ $uniqueId }}" @endif
                        style="height:auto">{!! $notification->content_app ?? '' !!}</textarea>
                </div>
            </div>
        </div>
    </div>
</div>
@isset($customVariableKeys)
    <p>شما می توانید از متغیرهای زیر در محتوای نوتیفیکیشن و یا عنوان ایمیل استفاده کنید:</p>
    <div class="col-12 vars ltr">
        @foreach ($customVariableKeys as $keys)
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
        <script src="{{ Vite::asset('resources/assets/js/pages/notif-global-form.js') }}" type="module"></script>
    @endpush
@endonce
