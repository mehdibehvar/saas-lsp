<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">پس از نتیجه آزمون</div>

        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['result_exam']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="support_notifications[result_exam][sms]" class="switch"
                            {{ !empty($settings['result_exam']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($settings['result_exam']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="support_notifications[result_exam][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $settings['result_exam']['sms_content'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['result_exam']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="support_notifications[result_exam][email]"
                            {{ !empty($settings['result_exam']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($settings['result_exam']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="support_notifications[result_exam][email_title]"
                       placeholder="عنوان ایمیل" value="{{ $settings['result_exam']['email_title'] ?? '' }}">
                <textarea name="support_notifications[result_exam][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $settings['result_exam']['email_content'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            <div data-jsc="copy" data-value="#user.display_name#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #user.display_name#
            </div>
            <div data-jsc="copy" data-value="#answersheet.score#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #answersheet.score#
            </div>
            <div data-jsc="copy" data-value="#answersheet.status#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #answersheet.status#
            </div>
            <div data-jsc="copy" data-value="#answersheet.url#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #answersheet.url#
            </div>
            <div data-jsc="copy" data-value="#exam.title#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #exam.title#
            </div>
        </div>
    </div>
</div>
