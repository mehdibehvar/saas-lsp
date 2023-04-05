<form method="POST" action="{{ $node ? route('accounting.node.update', $node->id) : route('accounting.node.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-md-4 col-12">
        <div class="input-group">
            <label for="driver">نوع</label>
            <select name="type" id="type">
                @foreach(\App\Modules\Accounting\Enums\CodingNodeType::cases() as $type)
                    <option
                        {{ isset($node) && $node->type == $type ? 'selected' : '' }} value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-4 col-12">
        <div class="input-group">
            <label for="type">عنوان</label>
            <input type="text" name="title" id="title" value="{{ $node->title ?? null }}">
        </div>
    </div>

    <div class="col-md-4 col-12">
        <div class="input-group">
            <label for="type">شناسه حساب</label>
            <input type="text" class="ltr" name="code" id="code" value="{{ $node->code ?? null }}">
        </div>
    </div>

    <div class="col-md-4 col-12">
        <div class="input-group">
            <label for="side">بستانکار یا بدهکار</label>
            <select name="side" id="side">
                <option value="">نامشخص</option>
                @foreach(\App\Modules\Accounting\Enums\CodingNodeSide::cases() as $side)
                    <option {{ isset($node) && $node->side == $side ? 'selected' : '' }}
                            value="{{ $side->value }}">{{ $side->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12">
        <div class="row">
            <div class="col-sm-8 col-12">
                <label>
                    <input class="switch" type="checkbox"
                           name="editable" {{ isset($node) && $node->editable ? 'checked' : '' }}>
                    قابل ویرایش / غیرقابل ویرایش
                </label>
            </div>
            <div class="col-12 col-sm-4 me-auto d-flex">
                <button class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>
    <div class="col-lg-12 ajax-response"></div>
</form>
