<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{$settings->getConfig('after_user_registered')->getTitle()}}</div>
        </div>
        <input type="hidden" name="notifications[after_user_registered][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[after_user_registered][title]" value="ارسال پس از ثبت نام کاربر">

        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('after_user_registered')->isSendSms() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[after_user_registered][is_send_sms]" class="switch" value="1"
                            {{ $settings->getConfig('after_user_registered')->isSendSms() ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(!$settings->getConfig('after_user_registered')->isSendSms())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[after_user_registered][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $settings->getConfig('after_user_registered')->getSmsContent() }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('after_user_registered')->isSendEmail() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[after_user_registered][is_send_email]" value="1"
                            {{ $settings->getConfig('after_user_registered')->isSendEmail() ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(!$settings->getConfig('after_user_registered')->isSendEmail())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[after_user_registered][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $settings->getConfig('after_user_registered')->getEmailTitle() }}">
                <textarea name="notifications[after_user_registered][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $settings->getConfig('after_user_registered')->getEmailContent() }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($settings->getConfig('after_user_registered')->getCustomVariableKeys() as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
