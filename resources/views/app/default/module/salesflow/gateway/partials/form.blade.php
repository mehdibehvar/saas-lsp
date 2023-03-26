<form method="POST" action="{{ isset($gateway) ? route('salesflow.gateway.update', $gateway->id) : route('salesflow.gateway.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="name_en">نام انگلیسی</label>
            <input type="text" name="name_en" id="name_en" class="ltr"
                   value="{{ $gateway->name_en ?? '' }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="name_fa">نام فارسی</label>
            <input type="text" name="name_fa" id="name_fa"
                   value="{{ $gateway->name_fa ?? '' }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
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

    <div class="col-12 mb-5">
        <label for="value">اطلاعات ورود به درگاه (هر آیتم را در یک خط و مقادیر را با : از هم جدا کنید)</label>
        <textarea name="auth_info" id="auth_info" class="ltr">{!! isset($gateway) ? $gateway->serializeAuthInfo() : '' !!}</textarea>
    </div>

    <div class="col-sm-8">
        <label>
            <input class="switch" type="checkbox"
                   name="is_active" {{ isset($gateway) && $gateway->is_active ? 'checked="checked"' : '' }}>
            وضعیت فعال / غیرفعال باشد
        </label>
    </div>
    <div class="col-sm-4 d-flex">
        <button type="submit" class="btn-primary px-4 me-auto">ذخیره</button>
    </div>
    <div class="col-lg-12 ajax-response"></div>
</form>
