<div class="tab-content timing p-4 row">
    <div class="col-12">
        <h3>زمان بندی و روش ارسال:</h3>
        <p>مشخص کنید اطلاعیه ها در چه زمانی ارسال شوند.</p>
    </div>
    <div class="col-md-6 col-12">
        <div class="row">
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <input class="form-check-input select-type" checked type="radio" name="timing_type" value="now">
                <span>همین الان ارسال کن</span>
            </div>
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <input class="form-check-input select-type" type="radio" name="timing_type" value="special_date">
                <div class="input-group">
                    <label>در زمان خاص</label>
                    <input type="text" name="send_at_date" class="datepicker input"
                           placeholder="تاریخ ارسال" style="max-width: 120px !important;">
                    <input type="text" name="send_at_hour" class="input"
                        placeholder="ساعت ارسال (مثال: 13:30)">
                </div>
            </div>
            <h4>روش ارسال</h4>
            <div class="col-12 d-flex justify-items-center align-items-center gap-2">
                <div class="input-group">
                    <label>بسته های ارسال </label>
                    <input type="number" name="bundle_size" value="100" style="min-width: 90px">
                    <label> تایی با تاخیر </label>
                    <input type="number" name="bundle_delay" value="0" style="min-width: 90px">
                    <label style="min-width: auto">ثانیه</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn-primary d-flex me-auto px-4">ارسال نهایی</button>
    </div>
</div>
