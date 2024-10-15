<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">پس از نتیجه آزمون</div>
        </div>
        <input type="hidden" name="notifications[7][event]" value="{{$viewData['notification_7']['event']['id']}}">
        <input type="hidden" name="notifications[7][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[7][event]" value="{{$viewData['notification_7']['event']['id']}}">
        <input type="hidden" name="notifications[7][id]" value="{{$viewData['notification_7']['event']['id']}}">
        <input type="hidden" name="notifications[7][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[7][title]" value="ارسال پس از ثبت نام کاربر">
        <input type="hidden" name="notifications[7][payload][mail_theme]" value="default">
        <input type="hidden" name="notifications[7][is_send_sms]" value="{{$viewData['notification_7']['condition_data']['is_sms_send'] ?? false}}">
        <input type="hidden" name="notifications[7][is_send_email]" value="{{$viewData['notification_7']['condition_data']['is_email_send'] ?? false}}">
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($viewData['notification_7']['condition_data']['is_sms_send']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[7][channels][sms]" class="switch"
                            {{ !empty($viewData['notification_7']['condition_data']['is_sms_send']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($viewData['notification_7']['condition_data']['is_sms_send']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[7][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $viewData['notification_7']['notification']['content_sms'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($viewData['notification_7']['condition_data']['is_email_send']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[7][channels][email]"
                            {{ !empty($viewData['notification_7']['condition_data']['is_email_send']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($viewData['notification_7']['condition_data']['is_email_send']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[7][title]" placeholder="عنوان ایمیل"
                       value="{{ $viewData['notification_7']['notification']['mail_title'] ?? '' }}">
                <textarea name="notifications[7][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $viewData['notification_7']['notification']['content_mail'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($viewData['notification_7']['customVariableKeys'] as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
