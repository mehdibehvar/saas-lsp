<div class="col-12 mb-3">
    <div class="card-table">
        <div class="item fix" onclick="event.stopPropagation()">
            <div class="header lg"><i class="si-megaphone-r"></i>اطلاع رسانی</div>
            <div class="t-subtitle mt-neg-10">{{ $data->title }}</div>
        </div>
        <input type="hidden" name="notifications[{{ $eventNotifyConfigName }}][event]" value="{{ $data->event_id }}">
        <input type="hidden" name="notifications[{{ $eventNotifyConfigName }}][user_id_column]" value="users.id">
        <input type="hidden" name="notifications[{{ $eventNotifyConfigName }}][title]" value="{{ $data->title }}">
        <input type="hidden" name="notifications[{{ $eventNotifyConfigName }}][is_active]" value="on">

        <div class="scroll">
            <div onclick="event.stopPropagation()"
                 class="item activable {{ ! $data->is_active_sms ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" name="notifications[{{ $eventNotifyConfigName }}][channels][]" class="switch" value="sms"
                            {{ $data->is_active_sms ? 'checked' : '' }}>
                        پیامک
                    </label>
                    @if(! $data->is_active_sms)
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <textarea name="notifications[{{ $eventNotifyConfigName }}][content_sms]" rows="3"
                          placeholder="متن پیامک">{{ $data->content_sms }}</textarea>
            </div>
            <div onclick="event.stopPropagation()"
                 class="item activable {{ ! $data->is_active_email ? 'disable' : '' }}">
                <div class="header">
                    <label>
                        <input type="checkbox" class="switch" name="notifications[{{ $eventNotifyConfigName }}][channels][]" value="email"
                            {{ $data->is_active_email ? 'checked' : '' }}>
                        ایمیل
                    </label>
                    @if(!$data->is_active_email)
                        <span class="badge badge-secondary-light sm me-auto">غیرفعال</span>
                    @endif
                </div>
                <input type="text" name="notifications[{{ $eventNotifyConfigName }}][payload][mail_title]" placeholder="عنوان ایمیل"
                       value="{{ $data->mail_title }}">
                <textarea name="notifications[{{ $eventNotifyConfigName }}][content_mail]" placeholder="متن ایمیل"
                          rows="3">{{ $data->content_mail }}</textarea>
            </div>
        </div>
        <div class="footer" style="flex-wrap: wrap;justify-content: left;">
            <span class="ms-auto t-subtitle" style="min-width: 200px">متغیرهای قابل استفاده در متن:</span>
            @foreach($data->custom_variable_keys as $key)
                <div data-jsc="copy" data-value="{{$key}}" data-tooltip="برای کپی کلیک کنید"
                     class="badge-primary-light rounded sm ltr hoverable cursor-pointer copy-toast">
                    {{$key}}
                </div>
            @endforeach
        </div>
    </div>
</div>
