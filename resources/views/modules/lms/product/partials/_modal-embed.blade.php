<div class="modal lg" id="modal-embed" data-domain="{{ setting('client_url') }}">
    <div class="card">
        <div class="header">
            <i class="icon si-code-r"></i>
            <span>خروجی امبد</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content ltr">
            <div class="row">
                <div class="col-9">
                    <div class="input-group">
                        <label class="rtl w-100 justify-content-between">کد فرم ثبت‌نام سریع
                            <i class="si-copy-r cursor-pointer" data-jsc="copy" id="form-copy"></i>
                        </label>
                        <textarea id="form-input" rows="10" data-jsc="copy" class="copy-toast"></textarea>
                    </div>

                    <hr class="line-separator mt-2">

                    <div class="input-group">
                        <label class="rtl w-100 justify-content-between">پیش نمایش</label>
                        <div class="p-3" id="form-preview"></div>
                    </div>
                </div>

                <div class="col-3">
                    <span class="d-block w-100 rtl text-end">فیلدها:</span>
                    <div id="input-fields">
                        @foreach($registerSetting['options'] as $key => $value)
                            @php($isChecked = in_array($key, json_decode($registerSetting['value'], true)))
                            <label class="btn sm mt-2 w-100 justify-content-between"
                                   data-tooltip="{{ $isChecked ? 'این فیلد در تنظیمات ثبت‌نام اجباری و غیرقابل تغییر است .' : null }}">
                                <input type="checkbox" class="switch show-all-task" name="{{ $key }}"
                                        data-placeholder="{{ $value }}" {{ $isChecked ? 'checked disabled' : ''}}>
                                {{ $value }}
                            </label>
                        @endforeach
                    </div>

                    <hr class="line-separator mt-2">

                    <span class="d-block w-100 rtl text-end">درگاه پرداخت:</span>

                    <div id="input-gateway">
                        @foreach($gateways as $gateway)
                            <label class="btn sm mt-2 w-100 justify-content-between">
                                <input type="radio" name="gateway" class="switch show-all-task" value="{{ $gateway->name_en }}"
                                        {{ $gateway->is_default ? 'checked' : '' }}>
                                {{ $gateway->name_fa }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

