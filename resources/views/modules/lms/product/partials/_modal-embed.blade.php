<div class="modal lg" id="modal-embed" data-domain="{{ setting('_env_client_url') }}">
    <div class="card">
        <div class="header">
            <i class="icon si-code-r"></i>
            <span>خروجی امبد</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content ltr">
            @php
                $registrationOptions = [
                    'mobile' => 'شماره موبایل',
                    'email' => 'ایمیل',
                    'display_name' => 'نام و نام خانوادگی',
                    'password' => 'رمز عبور',
                    'gender' => 'جنسیت',
                    'coupon' => 'کد تخفیف',
                ];
                $requiredRegisterField = json_decode(setting('required_registration_fields'));
                $uniqueKeys = [
                    'mobile' => 'شماره موبایل',
                    'email' => 'ایمیل',
                ];
                $uniqueKey = null;

                $link = "<a class='text-primary' href='".route('core.setting', ['module' => 'platform', 'menu' => 'platform', 'tab' => 'authenticate'])."'>تنظیمات احراز هویت</a>";
                $alert = "برای استفاده از ثبت نام سریع باید در {$link} قسمت 'فیلدهای اجباری فرم ثبت نام' از بین موبایل یا ایمیل، فقط باید یک گزینه را انتخاب کنید.";

                $activeUniqueKeys = array_intersect(array_keys($uniqueKeys), $requiredRegisterField);
                $countActiveUniqueKeys = count($activeUniqueKeys);

                $error = true;
                if ($countActiveUniqueKeys === 1) {
                    if (in_array('mobile', $requiredRegisterField) && !in_array('email', $requiredRegisterField)) {
                        $uniqueKey = 'mobile';
                        $error = false;
                    } elseif (in_array('email', $requiredRegisterField) && !in_array('mobile', $requiredRegisterField)) {
                        $uniqueKey = 'email';
                        $error = false;
                    }
                } elseif ($countActiveUniqueKeys > 1 || $countActiveUniqueKeys === 0) {
                    $uniqueKey = null;
                }
            @endphp
            <div class="row">
                <div class="alert-error col-12 text-danger text-center rtl {{ $error ? '' : 'd-none' }}">
                    {!! $alert !!}
                </div>

                <div class="col-9">
                    <div class="input-group">
                        <label class="rtl w-100 justify-content-between">کد فرم ثبت‌نام سریع
                            <span class="alert-error {{ $error ? '' : 'd-none' }}">⛔️</span>
                            <i class="si-copy-r cursor-pointer {{ $error ? 'd-none' : '' }}" data-jsc="copy"
                               id="form-copy"></i>
                        </label>
                        <textarea id="form-input" rows="10"
                                  data-unique-keys="{{ json_encode(array_keys($uniqueKeys)) }}"></textarea>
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
                        @foreach($uniqueKeys as $key => $value)
                            @php($isChecked = $uniqueKey === $key)
                            <label class="btn sm mt-2 w-100 justify-content-between {{ $isChecked ? 'cursor-not-allowed' : '' }}"
                                   data-tooltip="{{ $isChecked ? 'این فیلد در تنظیمات ثبت‌نام اجباری و غیرقابل تغییر است .' : null }}">
                                <input type="checkbox" class="switch show-all-task" name="{{ $key }}"
                                       data-validate-required="{{ $isChecked ? 1 : 0 }}"
                                       data-active-default="{{ $isChecked ? 1 : 0 }}"
                                       data-title="{{ $value }}" {{ $isChecked ? 'checked disabled' : ''}}>
                                {{ $value }}
                            </label>
                        @endforeach
                        @foreach($registrationOptions as $key => $value)
                            @if(in_array($key, array_keys($uniqueKeys)))
                                @continue
                            @endif
                            @php($isChecked = in_array($key, $requiredRegisterField) )
                            <label class="btn sm mt-2 w-100 justify-content-between {{ $isChecked ? 'cursor-not-allowed' : '' }}"
                                   data-tooltip="{{ $isChecked ? 'این فیلد در تنظیمات ثبت‌نام اجباری و غیرقابل تغییر است .' : null }}">
                                <input type="checkbox" class="switch show-all-task" name="{{ $key }}"
                                       data-active-default="{{ $isChecked ? 1 : 0 }}"
                                       data-title="{{ $value }}" {{ $isChecked ? 'checked disabled' : ''}}>
                                {{ $value }}
                            </label>
                        @endforeach
                    </div>

                    <hr class="line-separator mt-2">

                    <span class="d-block w-100 rtl text-end">درگاه پرداخت:</span>

                    <div id="input-gateway">
                        @foreach($gateways as $gateway)
                            <label class="btn sm mt-2 w-100 justify-content-between">
                                <input type="radio" name="gateway" class="switch show-all-task"
                                       value="{{ $gateway->id }}"
                                       data-active-default="{{ $gateway->is_default ? 1 : 0 }}"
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

