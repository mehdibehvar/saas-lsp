<form method="POST" action="{{ $record ? route('accounting.record.update', $record->id) : route('accounting.record.store') }}"
      class="row" data-jsc="ajax-form" data-after-success="refresh">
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
            <label for="coding_id">حساب</label>
            <select name="coding_id" id="coding_id" class="select-js">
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
            <select name="from_id" id="from_id" class="select-js">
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
            <select name="to_id" id="to_id" class="select-js">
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
            <label for="refunded_at">تاریخ عودت وجه</label>
            <input type="text" name="refunded_at" id="refunded_at" class="datepicker"
                   value="{{ $record?->refunded_at?->format('Y-m-d') }}">
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="input-group">
            <label for="entity_type">آیتم مربوطه</label>
            <select name="entity_type" id="entity_type" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#items"
                    data-ajax='{"route":"{{ route('general.fetchEntities', ['gift' => $gift->id ?? null]) }}","_token":"{{ csrf_token() }}","name":"entity_id"}'>
                <option value="">انتخاب نوع آیتم</option>
                @foreach(\App\Core\General\Enums\EntityType::cases() as $type)
                    <option {{ isset($record->entity_type) && $type->getNamespace() == $record->entity_type ? 'selected' : '' }}
                            value="{{ $type->value }}">{{ $type->value }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <div class="row" id="items">
            @isset($record->entity_type)
                @include('AppComponent::dynamic-inputs', ['inputs' => \App\Core\General\Enums\EntityType::findByNamespace($record->entity_type)->getInputs(), 'default' => $record->entity_id])
            @endif
        </div>
    </div>

    <div class="col-12 mb-5">
        <label for="description">توضیحات</label>
        <textarea name="description" id="description">{!! $record->description ?? '' !!}</textarea>
    </div>

    <div class="col-12">
        <button class="btn-primary px-5">ذخیره</button>
    </div>
    <div class="col-lg-12 ajax-response"></div>
</form>
