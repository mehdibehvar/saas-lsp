<div class="row">
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12 mb-2">
                    <label class="lg">مشخص کنید اطلاعیه ها در چه زمانی ارسال شوند</label>
                </div>
                <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                    <input class="form-check-input select-type"
                           {{ !isset($massNotification) || !$massNotification->type->isSpecialDate() ? 'checked=checked' : '' }}
                           type="radio" name="timing_type" value="now">
                    <span>همین الان ارسال کن</span>
                </div>
                <div class="col-xl-6 d-flex justify-items-center align-items-center gap-2">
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
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="list-row-simple m-0">
            <div class="row">
                <div class="col-12">
                    <label class="lg">روش ارسال</label>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="input-group">
                        <label>بسته های ارسال </label>
                        <input class="text-center ltr pe-0" type="number" name="bundle_size"
                               value="{{ $massNotification->send_group_count ?? 100 }}">
                        <label class="min-w-fit"> تایی</label>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="input-group">
                        <label>با تاخیر </label>
                        <input class="text-center ltr pe-0" type="number" name="bundle_delay"
                               value="{{ $massNotification->send_group_delay ?? 0 }}">
                        <label class="min-w-fit">ثانیه</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 d-flex justify-content-end">
        @isset($massNotification)
            <button type="submit" class="btn-primary">ویرایش اطلاعات</button>
        @else
            <button type="submit" class="btn-primary">ارسال نهایی</button>
        @endisset
    </div>
</div>
