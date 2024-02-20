<div class="tab-content timing p-4 row">
    <div class="col-12">
        <h3>زمان بندی و روش ارسال:</h3>
        <p>مشخص کنید اطلاعیه ها در چه زمانی ارسال شوند.</p>
    </div>
    <div class="col-md-6 col-12">
        <div class="row">
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <input class="form-check-input select-type"
                       {{ !isset($massNotification) || !$massNotification->type->isSpecialDate() ? 'checked=checked' : '' }}
                       type="radio" name="timing_type" value="now">
                <span>همین الان ارسال کن</span>
            </div>
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <input class="form-check-input select-type"
                       {{ isset($massNotification) && $massNotification->type->isSpecialDate() ? 'checked=checked' : '' }}
                       type="radio" name="timing_type" value="special_date">
                <div class="input-group">
                    <label>در زمان خاص</label>
                    <input type="text" name="send_at_date" class="datepicker input"
                           value="{{ isset($massNotification) && $massNotification->type->isSpecialDate() ? $massNotification->start_at->format('Y-m-d') : '' }}"
                           placeholder="تاریخ ارسال" style="max-width: 120px !important;">
                    <input type="text" name="send_at_hour" class="input"
                           value="{{ isset($massNotification) && $massNotification->type->isSpecialDate() ? $massNotification->start_at->format('H:i') : '' }}"
                        placeholder="ساعت ارسال (مثال: 13:30)">
                </div>
            </div>
            <h4>روش ارسال</h4>
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <div class="input-group">
                    <label>بسته های ارسال </label>
                    <input type="number" name="bundle_size"
                           value="{{ $massNotification->send_group_count ?? 100 }}" style="min-width: 90px">
                    <label> تایی با تاخیر </label>
                    <input type="number" name="bundle_delay"
                           value="{{ $massNotification->send_group_delay ?? 0 }}" style="min-width: 90px">
                    <label style="min-width: auto">ثانیه</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        @isset($massNotification)
            <button type="submit" class="btn-primary d-flex me-auto px-4">ویرایش اطلاعات</button>
        @else
            <button type="submit" class="btn-primary d-flex me-auto px-4">ارسال نهایی</button>
        @endisset
    </div>
</div>
