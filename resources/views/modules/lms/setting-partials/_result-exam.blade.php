<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{$settings['after_test_result']['notification']['title']}}</div>
        </div>
        <input type="hidden" name="notifications[after_test_result][user_id_column]" value="cms_posts.author_id">
        <input type="hidden" name="notifications[after_test_result][title]" value="{{$settings['after_test_result']['notification']['title']}}">
        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['after_test_result']['condition_data']['is_send_sms']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[after_test_result][is_send_sms]" class="switch" value="1"
                            {{ !empty($settings['after_test_result']['condition_data']['is_send_sms']) ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if($settings['after_test_result']['condition_data']['is_send_sms'] == 0)
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[after_test_result][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $settings['after_test_result']['notification']['content_sms'] ?? '' }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ empty($settings['after_test_result']['condition_data']['is_send_email']) ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[after_test_result][is_send_email]" value="1"
                            {{ !empty($settings['after_test_result']['condition_data']['is_send_email']) ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(empty($settings['after_test_result']['condition_data']['is_send_email']))
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[after_test_result][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $settings['after_test_result']['notification']['mail_title'] ?? '' }}">
                <textarea name="notifications[after_test_result][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $settings['after_test_result']['notification']['content_mail'] ?? '' }}</textarea>
            </div>
        </div>
        <div class="footer">
            <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
            @foreach($settings['after_test_result']['customVariableKeys'] as $key)
                <div data-jsc="copy" data-value="#{{$key}}#" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    #{{$key}}#
                </div>
            @endforeach
        </div>
    </div>
</div>
