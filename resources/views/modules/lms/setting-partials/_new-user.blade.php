<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">پس از ثبت نام کاربر</div>
        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['users']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="support_notifications[users][sms]" class="switch"
                            {{ !empty($settings['users']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($settings['users']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="support_notifications[users][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $settings['users']['sms_content'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['users']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="support_notifications[users][email]"
                            {{ !empty($settings['users']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($settings['users']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="support_notifications[users][email_title]"
                       placeholder="عنوان ایمیل" value="{{ $settings['users']['email_title'] ?? '' }}">
                <textarea name="support_notifications[users][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $settings['users']['email_content'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            <div data-jsc="copy" data-value="#user.display.name#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #user.display.name#
            </div>
            <div data-jsc="copy" data-value="#cource.title#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #cource.title#
            </div>
            <div data-jsc="copy" data-value="#cource.url#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #cource.url#
            </div>
        </div>
    </div>
</div>
