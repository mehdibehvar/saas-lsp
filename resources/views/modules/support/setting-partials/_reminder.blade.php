<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">ایجاد تاپیک جدید</div>
            <div class="content mt-auto">
                <label>
                    <input type="checkbox" name="support_notifications[reminder][send_to_teachers]"
                        {{ !empty($supportNotificationsOptions['reminder']['send_to_teachers']) ? 'checked' : '' }}>
                    ارسال به مدرس اصلی
                </label>
                <label>
                    <input type="checkbox" name="support_notifications[reminder][send_to_mentors]"
                        {{ !empty($supportNotificationsOptions['reminder']['send_to_mentors']) ? 'checked' : '' }}>
                    ارسال به منتورها
                </label>
                <label>
                    <span>ارسال پس از</span>
                    <input class="sm" type="number" name="support_notifications[reminder][delay]"
                           value="{{ $supportNotificationsOptions['reminder']['delay'] ?? '' }}"
                           style="width: 70px">
                    <span>ساعت</span>
                </span>
                </label>
            </div>
        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($supportNotificationsOptions['reminder']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="support_notifications[reminder][sms]" class="switch"
                            {{ !empty($supportNotificationsOptions['reminder']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($supportNotificationsOptions['reminder']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="support_notifications[reminder][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $supportNotificationsOptions['reminder']['sms_content'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($supportNotificationsOptions['reminder']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="support_notifications[reminder][email]"
                            {{ !empty($supportNotificationsOptions['reminder']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($supportNotificationsOptions['reminder']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="support_notifications[reminder][email_title]"
                       placeholder="عنوان ایمیل"
                       value="{{ $supportNotificationsOptions['reminder']['email_title'] ?? '' }}">
                <textarea name="support_notifications[reminder][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $supportNotificationsOptions['reminder']['email_content'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto fs-14">متغیرهای قابل استفاده در متن:</span>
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
