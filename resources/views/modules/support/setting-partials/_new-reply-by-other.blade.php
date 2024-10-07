<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">رپلای جدید توسط دیگران</div>
            <div class="content mt-auto">
                <label>
                    <input type="checkbox" name="support_notifications[other_reply][send_to_owner]"
                        {{ !empty($settings['other_reply']['send_to_owner']) ? 'checked' : '' }}>
                    ارسال به صاحب تاپیک
                </label>
            </div>
        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['other_reply']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="support_notifications[other_reply][sms]" class="switch"
                            {{ !empty($settings['other_reply']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($settings['other_reply']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="support_notifications[other_reply][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $settings['other_reply']['sms_content'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['other_reply']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="support_notifications[other_reply][email]"
                            {{ !empty($settings['other_reply']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($settings['other_reply']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="support_notifications[other_reply][email_title]"
                       placeholder="عنوان ایمیل" value="{{ $settings['other_reply']['email_title'] ?? '' }}">
                <textarea name="support_notifications[other_reply][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $settings['other_reply']['email_content'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            <div data-jsc="copy" data-value="#topic.creator.display_name#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #topic.creator.display_name#
            </div>
            <div data-jsc="copy" data-value="#topic.title#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #topic.title#
            </div>
            <div data-jsc="copy" data-value="#topic.url#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #topic.url#
            </div>
        </div>
    </div>
</div>
