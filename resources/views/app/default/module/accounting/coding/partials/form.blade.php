<form method="POST" action="{{ $coding ? route('accounting.coding.update', $coding->id) : route('accounting.coding.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="driver">گروه کدینگ</label>
            <select name="account_group" id="account_group">
                @foreach(\App\Modules\Accounting\Enums\AccountGroups::cases() as $group)
                    <option
                        {{ isset($coding) && $coding->account_group == $group ? 'selected' : '' }} value="{{ $group->value }}">{{ $group->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="type">شناسه کدینگ</label>
            <input type="number" name="account_id" id="account_id"
                   value="{{ $coding->account_id ?? null }}">
        </div>
    </div>

    <div class="col-lg-12 col-md-6 col-12">
        <div class="input-group">
            <label for="label">عنوان کدینگ</label>
            <input type="text" name="account_name" id="account_name"
                   value="{{ $coding->account_name ?? null }}">
        </div>
    </div>

    <div class="col-12">
        <button class="btn-primary px-5">ذخیره</button>
    </div>
    <div class="col-lg-12 ajax-response"></div>
</form>
