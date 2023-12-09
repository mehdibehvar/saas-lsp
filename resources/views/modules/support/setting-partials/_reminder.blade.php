<div class="col-12 mb-3" style="border: 1px solid var(--secondary);border-radius: 4px;">
    <div class="row" style="gap: 0 0 !important;">
        <div class="col-md-4 col-12 px-3 py-4"
             style="border-left: 1px solid var(--secondary-50)">
            <h4 class="title mb-3">یادآوری برای تاپیک های رها شده</h4>
            <div class="form-group d-flex align-items-center gap-2 mb-3">
                <input type="checkbox" name="support_notifications[reminder][send_to_teachers]"
                       {{ !empty($supportNotificationsOptions['reminder']['send_to_teachers']) ? 'checked' : '' }}
                       id="reminder_send_to_teachers">
                <label for="reminder_send_to_teachers">ارسال به مدرس اصلی</label>
            </div>
            <div class="form-group d-flex align-items-center gap-2 mb-3">
                <input type="checkbox" name="support_notifications[reminder][send_to_mentors]"
                       {{ !empty($supportNotificationsOptions['reminder']['send_to_mentors']) ? 'checked' : '' }}
                       id="reminder_send_to_mentors">
                <label for="reminder_send_to_mentors">ارسال به منتورها</label>
            </div>
            <div class="form-group d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center gap-2">
                        <span>ارسال پس از</span>
                        <input type="number" name="support_notifications[reminder][delay]"
                               value="{{ $supportNotificationsOptions['reminder']['delay'] ?? '' }}"
                               style="width:80px">
                        <span>ساعت</span>
                    </span>
            </div>
        </div>
        <div class="col-md-4 col-12" style="border-left: 1px solid var(--secondary-50)">
            <h4 class="d-flex align-items-center gap-2 py-2" style="border-bottom: 1px solid var(--secondary-50)">
                <input type="checkbox" name="support_notifications[reminder][sms]" id="reminder_sms"
                        {{ !empty($supportNotificationsOptions['reminder']['sms']) ? 'checked' : '' }}>
                <label for="reminder_sms">پیامک</label>
            </h4>
            <textarea name="support_notifications[reminder][sms_content]" class="my-2" rows="3"
                      placeholder="محتوای پیامک">{{ $supportNotificationsOptions['reminder']['sms_content'] ?? '' }}</textarea>
        </div>
        <div class="col-md-4 col-12">
            <h4 class="d-flex align-items-center gap-2 py-2" style="border-bottom: 1px solid var(--secondary-50)">
                <input type="checkbox" name="support_notifications[reminder][email]" id="reminder_email"
                        {{ !empty($supportNotificationsOptions['reminder']['email']) ? 'checked' : '' }}>
                <label for="reminder_email">ایمیل</label>
            </h4>
            <input type="text" name="support_notifications[reminder][email_title]"
                   value="{{ $supportNotificationsOptions['reminder']['email_title'] ?? '' }}"
                   class="mt-2" placeholder="عنوان ایمیل">
            <textarea name="support_notifications[reminder][email_content]" class="my-2" rows="3"
                      placeholder="محتوای ایمیل">{{ $supportNotificationsOptions['reminder']['email_content'] ?? '' }}</textarea>
        </div>
        <div class="col-12 ltr px-3 py-2" style="border-top: 1px solid var(--secondary)">
            <span>Vars:</span>
            <button data-jsc="copy" data-value="#topic.title#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #topic.title#
            </button>
            <button data-jsc="copy" data-value="#topic.url#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #topic.url#
            </button>
            <button data-jsc="copy" data-value="#topic.creator.display_name#"
                    class="d-inline-block t-subtitle px-2" data-tooltip="برای کپی کلیک کنید"
                    type="button">
                #topic.creator.display_name#
            </button>
        </div>
    </div>
</div>
