<form action="{{ isset($variable) ? route('bpms.variable.update', ['workflow' => $workflow->id, 'variable' => $variable->id]) : route('bpms.variable.store', $workflow->id) }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="row">
        <div class="col-md-4 col-sm-6">
            <div class="input-group">
                <label>نوع</label>
                <select name="type" class="workflow-variable-type">
                    @foreach($variableTypes as $case)
                        <option {{ isset($variable) && $variable->type == $case ? 'selected' : '' }}
                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="input-group">
                <label>عنوان فارسی</label>
                <input type="text" name="name_fa" value="{{ $variable->name_fa ?? '' }}">
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="input-group">
                <label>عنوان انگلیسی</label>
                <input type="text" name="name_en" class="ltr" value="{{ $variable->name_en ?? '' }}">
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="input-group">
                <label>جهت نمایش متن</label>
                <select name="direction">
                    <option {{ !isset($variable->payload['direction']) || $variable->payload['direction'] == 'rtl' ? 'selected' : '' }}
                            value="rtl">راست چین</option>
                    <option {{ isset($variable->payload['direction']) && $variable->payload['direction'] == 'ltr' ? 'selected' : '' }}
                            value="ltr">چپ چین</option>
                </select>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="input-group">
                <label>مرحله مربوطه</label>
                <select name="state_id" class="state_id">
                    <option value="">متغیر سراسری</option>
                    @foreach($workflow->states as $state)
                        <option {{ isset($variable) && $variable->state_id == $state->id ? 'selected' : '' }}
                                value="{{ $state->id }}">{{ $state->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="{{--col-md-6--}} col-12 select-choices {{ isset($variable) && !$variable->type->isSelect() ? 'd-none' : '' }}">
            <div class="textarea">
                <label>موارد قابل انتخاب (هر آیتم در یک خط، کلید:مقدار)</label>
                <textarea name="payload[choices]" rows="3"
                          placeholder="Sample: &#10;easy:آسان &#10;hard:سخت"
                          class="ltr">{!! isset($variable->payload['choices']) ? serializeKeyValue($variable->payload['choices']) : '' !!}</textarea>
            </div>
        </div>

        <div class="col-md-6 col-12">
            <p>اعتبار سنجی</p>
            <div class="textarea">
                <textarea name="validation" rows="2" class="ltr">{!! $variable->validation ?? '' !!}</textarea>
            </div>
            <div class="fs-12 text-warning">required|fullname|numeric|in:1,2|email|mobile|string|datetime</div>
        </div>

        <div class="col-md-6 col-12">
            <p>توضیحات</p>
            <div class="textarea">
                <textarea name="description" rows="2">{!! $variable->description ?? '' !!}</textarea>
            </div>
        </div>

        <div class="col-12 ">
            <div class="row align-items-center">
                <div class="col-lg-8 d-flex gap-4">
{{--                    <label data-tooltip="ورود مقدار این متغیر در فرم الزامی می باشد.">
                        <input class="switch" type="checkbox"
                               name="validation[required]" {{ isset($variable->validation['required']) && $variable->validation['required'] ? 'checked' : ''  }}>
                        <span>فیلد الزامی</span>
                    </label>--}}

                    <label data-tooltip="با فعال سازی این گزینه این متغیر در فرم هایی که به کاربر نشان داده می‌شود وجود خواهد داشت.">
                        <input class="switch" type="checkbox"
                               name="display_in_client_form" {{ isset($variable) && $variable->display_in_client_form ? 'checked' : ''  }}>
                        <span>نمایش در فرم سمت کاربر</span>
                    </label>

                    <label data-tooltip="مقدار متغیر های ویژه در بخش توضیحات تسک های CRM نمایش داده می‌شود.">
                        <input class="switch" type="checkbox"
                               name="is_key" {{ isset($variable) && $variable->is_key ? 'checked' : ''  }}>
                        <span>متغیر ویژه</span>
                    </label>
                </div>
                <div class="col-lg-4 d-flex">
                    <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.workflow-variable-type').each(function (index, elm) {
                if($(elm).val() == 'select') {
                    $(elm).closest('form').find('.select-choices').removeClass('d-none');
                }
            })
        })
        $(document).on('change', '.workflow-variable-type', function () {
            let _this = $(this),
                form = _this.closest('form')

            if(_this.val() == 'select') {
                form.find('.select-choices').removeClass('d-none')
            }else {
                form.find('.select-choices').addClass('d-none')
            }
        })
    </script>
@endpush
