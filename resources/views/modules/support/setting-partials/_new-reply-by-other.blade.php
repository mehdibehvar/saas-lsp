<div class="col-12 mb-3" style="border: 1px solid var(--secondary);border-radius: 4px;">
    <div class="row" style="gap: 0 0 !important;">
        <div class="col-md-4 col-12 px-3 py-4"
             style="border-left: 1px solid var(--secondary-50)">
            <h4 class="title mb-3">رپلای جدید توسط دیگران</h4>
            <div class="form-group d-flex align-items-center gap-2 mb-3">
                <input type="checkbox" name="support_notifications[other_reply][send_to_owner]"
                       {{ !empty($supportNotificationsOptions['other_reply']['send_to_owner']) ? 'checked' : '' }}
                       id="other_reply_send_to_owner">
                <label for="other_reply_send_to_owner">ارسال به صاحب تاپیک</label>
            </div>
        </div>
        <div class="col-md-4 col-12" style="border-left: 1px solid var(--secondary-50)">
            <h4 class="d-flex align-items-center gap-2 py-2" style="border-bottom: 1px solid var(--secondary-50)">
                <input type="checkbox" name="support_notifications[other_reply][sms]" id="other_reply_sms"
                        {{ !empty($supportNotificationsOptions['other_reply']['sms']) ? 'checked' : '' }}>
                <label for="other_reply_sms">پیامک</label>
            </h4>
            <textarea name="support_notifications[other_reply][sms_content]" class="my-2" rows="3"
                      placeholder="محتوای پیامک">{{ $supportNotificationsOptions['other_reply']['sms_content'] ?? '' }}</textarea>
        </div>
        <div class="col-md-4 col-12">
            <h4 class="d-flex align-items-center gap-2 py-2" style="border-bottom: 1px solid var(--secondary-50)">
                <input type="checkbox" name="support_notifications[other_reply][email]" id="other_reply_email"
                        {{ !empty($supportNotificationsOptions['other_reply']['email']) ? 'checked' : '' }}>
                <label for="other_reply_email">ایمیل</label>
            </h4>
            <input type="text" name="support_notifications[other_reply][email_title]"
                   value="{{ $supportNotificationsOptions['other_reply']['email_title'] ?? '' }}"
                   class="mt-2" placeholder="عنوان ایمیل">
            <textarea name="support_notifications[other_reply][email_content]" class="my-2" rows="3"
                      placeholder="محتوای ایمیل">{{ $supportNotificationsOptions['other_reply']['email_content'] ?? '' }}</textarea>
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
            <button data-jsc="copy" data-value="#actor.id#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #actor.id#
            </button>
            <button data-jsc="copy" data-value="#actor.display_name#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #actor.display_name#
            </button>
            <button data-jsc="copy" data-value="#actor.email#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #actor.email#
            </button>
            <button data-jsc="copy" data-value="#actor.mobile#" class="d-inline-block t-subtitle px-2"
                    data-tooltip="برای کپی کلیک کنید" type="button">
                #actor.mobile#
            </button>
        </div>
    </div>
</div>
