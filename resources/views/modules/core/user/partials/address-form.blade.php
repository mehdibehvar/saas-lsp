<form class="ajax-form pt-sm-4" method="post" action="{{ safe_route('core.user.update-address') }}"
      data-jsc="ajax-form">
    <div class="row align-items-center gy-2">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div class="col-12 d-flex">
            <label class="lg icon-light"><i class="icon si-pin-3"></i>نشانی کاربر: </label>
        </div>
        <div class="col-6 col-md-4 col-lg-6">
            <div class="input-group">
                <label>کشور</label>
                <select name="country_id" class="select2-standard" data-placeholder="انتخاب کنید ..."
                        data-ajax_url="{{ safe_route('core.location.country.getForSelect') }}">
                    @isset($address->country_id)
                        <option value="{{ $address->country_id }}">{{ $address->country->name }}</option>
                    @endisset
                </select>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-6">
            <div class="input-group">
                <label>استان</label>
                <select name="province_id" class="select2-standard" data-placeholder="انتخاب کنید ..."
                        data-ajax_url="{{ safe_route('core.location.province.getForSelect') }}">
                    @isset($address->province_id)
                        <option value="{{ $address->province_id }}">{{ $address->province->name }}</option>
                    @endisset
                </select>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-6">
            <div class="input-group">
                <label>شهر</label>
                <select name="city_id" class="select2-standard" data-placeholder="انتخاب کنید ..."
                        data-ajax_url="{{ safe_route('core.location.city.getForSelect') }}">
                    @isset($address->city_id)
                        <option value="{{ $address->city_id }}">{{ $address->city->name }}</option>
                    @endisset
                </select>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-6">
            <div class="input-group">
                <label style="min-width:auto">کدپستی</label>
                <input type="text" name="postal_code" class="ltr" value="{{ $address->postal_code ?? '' }}" placeholder="کد پستی را وارد کنید ...">
                </select>
            </div>
        </div>
        <div class="col-12">
            <textarea type="text" name="address" placeholder="آدرس ...">{{ $address->address ?? '' }}</textarea>
        </div>
        <div class="col-12">
            <div class="d-flex justify-content-end">
                <button class="btn-success px-5">ذخیره</button>
            </div>
        </div>
    </div>
</form>
