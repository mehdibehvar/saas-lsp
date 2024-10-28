<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{$settings->getConfig('course_complete_notification')->getTitle()}}</div>
        </div>
        <input type="hidden" name="notifications[course_complete_notification][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[course_complete_notification][title]" value="{{ $settings->getConfig('course_complete_notification')->getEmailTitle() }}">
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('course_complete_notification')->isSendSms() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[course_complete_notification][is_send_sms]" class="switch" value="1"
                            {{ $settings->getConfig('course_complete_notification')->isSendSms() ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(!$settings->getConfig('course_complete_notification')->isSendSms())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[course_complete_notification][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $settings->getConfig('course_complete_notification')->getSmsContent() }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('course_complete_notification')->isSendEmail() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[course_complete_notification][is_send_email]" value="1"
                            {{ $settings->getConfig('course_complete_notification')->isSendEmail() ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(!$settings->getConfig('course_complete_notification')->isSendEmail())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[course_complete_notification][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $settings->getConfig('course_complete_notification')->getEmailTitle() }}">
                <textarea name="notifications[course_complete_notification][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $settings->getConfig('course_complete_notification')->getEmailContent() }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($settings->getConfig('course_complete_notification')->getCustomVariableKeys() as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
