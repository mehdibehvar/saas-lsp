<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{ $settings->getConfig('after_test_result')->getTitle() }}</div>
        </div>
        <input type="hidden" name="notifications[after_test_result][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[after_test_result][title]" value="{{ $settings->getConfig('after_test_result')->getEmailTitle() }}">
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('after_test_result')->isSendSms() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[after_test_result][is_send_sms]" class="switch" value="1"
                            {{ $settings->getConfig('after_test_result')->isSendSms() ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(!$settings->getConfig('after_test_result')->isSendSms())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[after_test_result][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $settings->getConfig('after_test_result')->getSmsContent() }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig('after_test_result')->isSendEmail() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[after_test_result][is_send_email]" value="1"
                            {{ $settings->getConfig('after_test_result')->isSendEmail() ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(!$settings->getConfig('after_test_result')->isSendEmail())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[after_test_result][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $settings->getConfig('after_test_result')->getEmailTitle() }}">
                <textarea name="notifications[after_test_result][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $settings->getConfig('after_test_result')->getEmailContent() }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($settings->getConfig('after_test_result')->getCustomVariableKeys() as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
