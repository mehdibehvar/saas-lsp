<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">پس از ثبت نام کاربر</div>
        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($viewData['users']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="lms_notifications[users][sms]" class="switch"
                            {{ !empty($viewData['users']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($viewData['users']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="lms_notifications[users][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $viewData['notification_6']['notification']['content_sms'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($viewData['users']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="lms_notifications[users][email]"
                            {{ !empty($viewData['users']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($viewData['users']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="lms_notifications[users][email_title]"
                       placeholder="عنوان ایمیل" value="{{ $viewData['users']['email_title'] ?? '' }}">
                <textarea name="lms_notifications[users][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $viewData['notification_6']['notification']['content_mail'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
        @foreach($viewData['notification_6']['customVariableKeys'] as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
