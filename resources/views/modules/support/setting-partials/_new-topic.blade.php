<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">ایجاد تاپیک جدید</div>
            <div class="content mt-auto">
                <label>
                    <input type="checkbox" name="support_notifications[topics][send_to_teachers]"
                        {{ !empty($supportNotificationsOptions['topics']['send_to_teachers']) ? 'checked' : '' }}>
                    ارسال به مدرس اصلی
                </label>
                <label>
                    <input type="checkbox" name="support_notifications[topics][send_to_mentors]"
                        {{ !empty($supportNotificationsOptions['topics']['send_to_mentors']) ? 'checked' : '' }}>
                    <span>ارسال به</span>
                    <input class="sm" type="number" name="support_notifications[topics][mentor_count]"
                           value="{{ $supportNotificationsOptions['topics']['mentor_count'] ?? '' }}"
                           style="width: 70px">
                    <span>منتور فعال</span>
                </label>
            </div>
        </div>
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($supportNotificationsOptions['topics']['sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="support_notifications[topics][sms]" class="switch"
                            {{ !empty($supportNotificationsOptions['topics']['sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(empty($supportNotificationsOptions['topics']['sms']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="support_notifications[topics][sms_content]" rows="3"
                          placeholder="متن پیامک">{{ $supportNotificationsOptions['topics']['sms_content'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($supportNotificationsOptions['topics']['email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="support_notifications[topics][email]"
                            {{ !empty($supportNotificationsOptions['topics']['email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($supportNotificationsOptions['topics']['email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="support_notifications[topics][email_title]"
                       placeholder="عنوان ایمیل" value="{{ $supportNotificationsOptions['topics']['email_title'] ?? '' }}">
                <textarea name="support_notifications[topics][email_content]" placeholder="متن ایمیل"
                          rows="3">{{ $supportNotificationsOptions['topics']['email_content'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto fs-14">متغیرهای قابل استفاده در متن:</span>
            <div data-jsc="copy" data-value="#actor.id#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #actor.id#
            </div>
            <div data-jsc="copy" data-value="#actor.display_name#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #actor.display_name#
            </div>
            <div data-jsc="copy" data-value="#actor.email#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #actor.email#
            </div>
            <div data-jsc="copy" data-value="#actor.mobile#" data-tooltip="برای کپی کلیک کنید"
                 class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                #actor.mobile#
            </div>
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
