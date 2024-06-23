<form method="POST" action="{{ isset($gateway) ? safe_route('salesflow.gateway.update', $gateway->id) : safe_route('salesflow.gateway.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-lg-3 col-md-6 col-12">
        <div class="input-group">
            <label for="name_en">نام انگلیسی</label>
            <input type="text" name="name_en" id="name_en" class="ltr"
                   value="{{ $gateway->name_en ?? '' }}">
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="input-group">
            <label for="name_fa">نام فارسی</label>
            <input type="text" name="name_fa" id="name_fa"
                   value="{{ $gateway->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="input-group">
            <label for="driver">نوع درگاه</label>
            <select name="driver" id="driver">
                @foreach(config('payment.persian_map') as $name => $persian)
                    <option
                        {{ isset($gateway) && $gateway->driver == $name ? 'selected' : '' }} value="{{ $name }}">{{ $persian }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-12">
        <div class="input-group">
            <label for="feePercentage">سهم درگاه (درصد)</label>
            <input type="text" name="feePercentage" id="feePercentage"
                   value="{{ $gateway->feePercentage ?? 0 }}">
        </div>
    </div>

    <div class="col-12 mb-5">
        <label for="value">اطلاعات ورود به درگاه (هر آیتم را در یک خط و مقادیر را با : از هم جدا کنید)</label>
        <textarea name="auth_info" id="auth_info" class="ltr">{!! isset($gateway) ? $gateway->textarea_auth_info : '' !!}</textarea>
    </div>

    <div class="col-sm-2">
        <label>
            <input class="switch" type="checkbox"
                   name="is_active" {{ isset($gateway) && $gateway->is_active ? 'checked="checked"' : '' }}>
            وضعیت فعال
        </label>
    </div>
    <div class="col-sm-3">
        <label>
            <input class="switch" type="checkbox"
                   name="isInstallmentPaymentAvailable" {{ isset($gateway) && $gateway->isInstallmentPaymentAvailable ? 'checked="checked"' : '' }}>
            امکان پرداخت اقساطی
        </label>
    </div>
    <div class="col-sm-3">
        <label>
            <input class="switch" type="checkbox"
                   name="isDiscountAvailable" {{ isset($gateway) && $gateway->isDiscountAvailable ? 'checked="checked"' : '' }}>
            امکان استفاده از کدتخفیف
        </label>
    </div>
    <div class="col-sm-4 d-flex">
        <button type="submit" class="btn-primary px-4 me-auto">ذخیره</button>
    </div>
</form>
