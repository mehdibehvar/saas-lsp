<form method="POST" action="{{ $record ? route('accounting.record.update', $record->id) : route('accounting.record.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="type">نوع</label>
            <select name="type" id="type" class="">
                @foreach(\App\Modules\Accounting\Enums\RecordType::cases() as $type)
                    <option {{ isset($record->type) && $type == $record->type ? 'selected' : '' }}
                            value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="coding_id">کدینگ</label>
            <select name="coding_id" id="coding_id" class="">
                @foreach($codings as $coding)
                    <option {{ isset($record->coding_id) && $coding['id'] == $record->coding_id ? 'selected' : '' }}
                            value="{{ $coding['id'] }}">{{ $coding['account_id'].' - '.$coding['account_name'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="from_id">از کدام کاربر</label>
            <select name="from_id" id="from_id">
                <option value="">انتخاب کنید ...</option>
                @foreach($users as $user)
                    <option {{ isset($record->from_id) && $record->from_id == $user['id'] ? 'selected' : '' }}
                            value="{{ $user['id'] }}">{{ $user['display_name'].' - '.$user['email'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="to_id">به کدام کاربر</label>
            <select name="to_id" id="to_id">
                <option value="">انتخاب کنید ...</option>
                @foreach($users as $user)
                    <option {{ isset($record->to_id) && $record->to_id == $user['id'] ? 'selected' : '' }}
                            value="{{ $user['id'] }}">{{ $user['display_name'].' - '.$user['email'] }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="amount">مبلغ</label>
            <input type="number" name="amount" id="amount" value="{{ $record->amount ?? null }}">
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="status">وضعیت</label>
            <select name="status" id="status" class="">
                @foreach(\App\Modules\Accounting\Enums\RecordStatus::cases() as $status)
                    <option {{ isset($record->status) && $status == $record->status ? 'selected' : '' }}
                            value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="refunded_at">تاریخ بازپرداخت</label>
            <input type="text" name="refunded_at" id="refunded_at" class="datepicker"
                   value="{{ $record?->refunded_at?->format('Y-m-d') }}">
        </div>
    </div>

    <div class="col-12 mb-5">
        <label for="description">توضیحات</label>
        <textarea name="description" id="description" >{!! $record->description ?? '' !!}</textarea>
    </div>

    <div class="col-12">
        <button class="btn-primary px-5">ذخیره</button>
    </div>
    <div class="col-lg-12 ajax-response"></div>
</form>
