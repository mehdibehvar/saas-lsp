<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('core.location.address.save')}}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl" value="{{ route('core.location.address.list') }}">
    @isset($address)
        <input type="hidden" name="address_id" value="{{$address->id}}">
    @endisset
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="users">کاربر</label>
            <select name="user_id" class="js-users">
                @isset($address)
                    <option value="{{$address->user_id}}" selected="selected">{{$address->user->display_name}}</option>
                @endisset
            </select>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="cities">شهر</label>
            <select name="city_id" class="js-cities">
                @isset($address)
                    <option value="{{$address->city_id}}" selected="selected">{{$address->city->name}}</option>
                @endisset
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام گیرنده</label>
            <input type="text" name="receiver_name" value="{{ $address->receiver_name ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>موبایل گیرنده</label>
            <input type="text" name="receiver_mobile" value="{{ $address->receiver_mobile ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>کدپستی</label>
            <input type="text" name="postal_code" value="{{ $address->postal_code ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>عرض جغرافیایی</label>
            <input type="text" name="latitude" value="{{ $address->latitude ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>طول جغرافیایی</label>
            <input type="text" name="longitude" value="{{ $address->longitude ?? '' }}">
        </div>
    </div>
    <div class="col-lg-12 col-12">
        <div class="input-group">
            <label>آدرس</label>
            <input type="text" name="address" value="{{ $address->address ?? '' }}">
        </div>
    </div>
    <div class="col-sm-8 col-12">
        <label>
            <input type="hidden" name="is_verified" value="0" />
            <input class="switch" type="checkbox"
                   value="1"
                   name="is_verified" {{ isset($address) && $address->is_verified ? 'checked' : '' }}>
            وضعیت تایید شده / تایید نشده باشد
        </label>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>

@section("footer")
    @include('Script::select2')
    <script>
        $(document).ready(function () {
            $('.js-cities').select2({
                ajax: {
                    url: '/core/city/list',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.data
                        };
                    }
                }
            });
            $('.js-users').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
@section("header")
    <style>
        span.select2-container.select2-container--default.select2-container--open {
            z-index: 10000000000000000000;
        }
    </style>
@endsection
