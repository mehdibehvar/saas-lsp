<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('core.bank.account.save')}}">
    @csrf
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    <input type="hidden" name="backurl" value="{{ route('core.bank.account.list') }}">
    @isset($account)
        <input type="hidden" name="bank_account_id" value="{{$account->id}}">
    @endisset
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="users">کاربر</label>
            <select name="user_id" class="js-users">
                @isset($account)
                    <option value="{{$account->user_id}}" selected="selected">{{$account->user->display_name}}</option>
                @endisset
            </select>
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="cities">بانک</label>
            <select name="bank_id" class="js-banks">
                @if(isset($account) && !is_null($account->bank_id))
                    <option value="{{$account->bank_id}}" selected="selected">{{$account->bank->bank_name}}</option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>نام صاحب حساب</label>
            <input type="text" name="owner_name" value="{{ $account->owner_name ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>شماره کارت</label>
            <input type="text" name="card_number" value="{{ $account->card_number ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>شماره شبا</label>
            <input type="text" name="sheba_number" value="{{ $account->sheba_number ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>شماره حساب</label>
            <input type="text" name="account_number" value="{{ $account->account_number ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>وضعیت</label>
            <select name="status" id="" class="select-js-department_id">
                <option value="" selected disabled>انتخاب کن ...</option>
                @foreach($statuses as $name => $persianName)
                    <option
                        value="{{ $name }}" {{ $account?->status == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>نوع Iban</label>
            <select name="iban" id="" class="select-js-department_id">
                <option selected disabled value="">انتخاب کن ...</option>
                @foreach($ibans as $name => $persianName)
                    <option
                        value="{{ $name }}" {{ $account?->iban == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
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
            $('.js-banks').select2({
                ajax: {
                    url: '/core/bank/list',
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
