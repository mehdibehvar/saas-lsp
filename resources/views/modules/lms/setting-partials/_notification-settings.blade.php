<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{ $settings->getConfig($configKey)->getTitle() }}</div>
        </div>
        <input type="hidden" name="notifications[{{ $configKey }}][user_id_column]" value="users.id">
        <input type="hidden" name="notifications[{{ $configKey }}][title]" value="{{ $settings->getConfig($configKey)->getTitle() }}">
        <input type="hidden" name="notifications[{{ $configKey }}][is_active]" value="on">

        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig($configKey)->isSendSms() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[{{ $configKey }}][is_send_sms]" class="switch" value="1"
                            {{ $settings->getConfig($configKey)->isSendSms() ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(!$settings->getConfig($configKey)->isSendSms())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[{{ $configKey }}][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $settings->getConfig($configKey)->getSmsContent() }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ !$settings->getConfig($configKey)->isSendEmail() ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[{{ $configKey }}][is_send_email]" value="1"
                            {{ $settings->getConfig($configKey)->isSendEmail() ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(!$settings->getConfig($configKey)->isSendEmail())
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[{{ $configKey }}][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $settings->getConfig($configKey)->getEmailTitle() }}">
                <textarea name="notifications[{{ $configKey }}][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $settings->getConfig($configKey)->getEmailContent() }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($settings->getConfig($configKey)->getCustomVariableKeys() as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
