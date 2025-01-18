<form class="row"
      action="{{ isset($predefinedMessage)
        ? safe_route('core.notify.api.admin.v3.predefined-message.update', $predefinedMessage['id'])
        : safe_route('core.notify.api.admin.v3.predefined-message.store') }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="entity_type" value="{{ $workflow->getMorphClass() }}" />
    <input type="hidden" name="entity_id" value="{{ $workflow->id }}" />
    @isset($predefinedMessage)
        <input type="hidden" name="_method" value="put" />
    @endisset
    <input type="hidden" name="backurl"
           value="{{ safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'predefined-message']) }}">
    <div class="col-12">
        <div class="input-group">
            <label>کانال‌های اطلاع رسانی</label>
            <label class="btn">
                <input type="checkbox" name="channels[]"
                       value="sms" {{ ! isset($predefinedMessage) || in_array('sms', $predefinedMessage['channels']) ? 'checked' : '' }}>
                پیامک
            </label>
            {{--<label class="btn">
                <input type="checkbox" name="channels"
                       value="email" {{ isset($predefinedMessage) && in_array('email', $predefinedMessage['channels']) ? 'checked' : '' }}>
                ایمیل
            </label>
            <label class="btn">
                <input type="checkbox" name="channels"
                       value="whatsapp" {{ isset($predefinedMessage) && in_array('whatsapp', $predefinedMessage['channels']) ? 'checked' : '' }}>
                واتس‌آپ
            </label>
            <label class="btn">
                <input type="checkbox" name="channels"
                       value="telegram" {{ isset($predefinedMessage) && in_array('telegram', $predefinedMessage['channels']) ? 'checked' : '' }}>
                تلگرام
            </label>--}}
        </div>
    </div>
    <div class="col-12">
        <div class="input-group">
            <label>عنوان پیام</label>
            <input type="text" name="title" placeholder="تایپ کنید ..." value="{{ $predefinedMessage['title'] ?? '' }}">
        </div>
    </div>
    <div class="col-12">
        <div class="card-table">
            <div class="scroll w-100 p-0">
                <div class="input-group b-0 border-radius-0">
                    <label>متن پیام</label>
                    <textarea class="message-textarea-{{ $predefinedMessage['id'] ?? 0 }}"
                              name="body" id="" rows="3"
                              placeholder="متن خود را بنویسید...">{{ $predefinedMessage['body'] ?? '' }}</textarea>
                </div>
            </div>
            <div class="footer">
                <span class="ms-auto t-subtitle">متغیرهای قابل استفاده در متن:</span>
                <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer"
                     data-jsc="append-value" data-target=".message-textarea-{{ $predefinedMessage['id'] ?? 0 }}"
                     data-append="#full_name#" data-tooltip="نام تماس گیرنده">#full_name#</div>
                <div class="badge-primary-light rounded sm ltr hoverable cursor-pointer"
                     data-jsc="append-value" data-target=".message-textarea-{{ $predefinedMessage['id'] ?? 0 }}"
                     data-append="#product_name#" data-tooltip="محصول یا مجودیت مربوط به تسک">#product_name#</div>
            </div>
        </div>
    </div>

    <div class="col-12 mt-2 d-flex">
        <button class="btn-primary sm me-auto">
            <i class="si-diskette d-none d-sm-inline-flex"></i>
            {{ isset($predefinedMessage) ? 'بروزرسانی' : 'ذخیره' }}
        </button>
    </div>
</form>
