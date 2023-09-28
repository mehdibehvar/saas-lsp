<form class="list-row-simple bg-secondary-7 m-0 user-file-form d-none" method="POST" action="/" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <select class="sm" name="" id="">
                <option value="">نوع</option>
            </select>
        </div>
        <div class="col-12">
            <textarea name="" id="" placeholder="توضیحات ..."></textarea>
        </div>
        <div class="col-xl-3 col-sm-6 d-flex justify-content-center justify-content-sm-start">
            <label class="fw-500">چقدر احتمال میدی پیگیری موفق باشه؟</label>
        </div>
        <div class="col-xxl-6 col-xl-4 col-sm-6">
            <div class="d-flex justify-content-center justify-content-sm-end justify-content-xl-start gap-2 mb-4 mb-sm-0">
                <input type="radio" name="success_probability" class="radio-image" value="5" data-tooltip="خیلی زیاد" style="background-image: url({{ site_url('img/face/hearts.svg') }}) !important;">
                <input type="radio" name="success_probability" class="radio-image" value="4" data-tooltip="نسبتاٌ زیاد" style="background-image: url({{ site_url('img/face/smile.svg') }}) !important;">
                <input type="radio" name="success_probability" class="radio-image" value="3" data-tooltip="احتمالش هست" style="background-image: url({{ site_url('img/face/meh.svg') }}) !important;">
                <input type="radio" name="success_probability" class="radio-image" value="2" data-tooltip="فکر نمی کنم" style="background-image: url({{ site_url('img/face/frown-slight.svg') }}) !important;">
                <input type="radio" name="success_probability" class="radio-image" value="1" data-tooltip="خیر" style="background-image: url({{ site_url('img/face/angry.svg') }}) !important;">
            </div>
        </div>
        <div class="col-xxl-2 col-xl-3 col-sm-8">
            <input type="text" class="sm datepicker-end ltr" name="" placeholder="تاریخ پیگیری بعدی"/>
        </div>
        <div class="col-xxl-1 col-xl-2 col-sm-4">
            <button class="btn-success sm w-100">ثبت</button>
        </div>
    </div>
</form>
