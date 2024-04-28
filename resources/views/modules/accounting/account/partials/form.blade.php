@php($isMoienOrTafsili = in_array($node->type ?? ($currentType ?? null), [\App\Modules\Accounting\Enums\AccountType::Moein, \App\Modules\Accounting\Enums\AccountType::Tafsili]))
<form method="POST"
      action="{{ $node ? safe_route('accounting.account.update', $node->id) : safe_route('accounting.account.store') }}"
      class="row pt-4" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input value="{{ $node->type ?? ($currentType ?? \App\Modules\Accounting\Enums\AccountType::Group) }}"
           type="hidden" name="type">
    <input type="hidden" name="parent_id" value="{{ $node->parent_id ?? ($parentId ?? null) }}">

    <div class="{{ $isMoienOrTafsili ? 'col-md-3' : 'col-md-4' }} col-12">
        <div class="input-group">
            <label for="type" style="min-width: auto;">شناسه حساب</label>
            <input type="text" class="ltr enter-tab" name="code" id="code"
                   value="{{ $node->code ?? ($currentCode ?? null) }}">
        </div>
    </div>

    <div class="{{ $isMoienOrTafsili ? 'col-md-3' : 'col-md-4' }} col-12">
        <div class="input-group">
            <label for="type" style="min-width: auto;">عنوان</label>
            <input type="text" name="title" id="title" class="enter-tab"
                   value="{{ $node->title ?? null }}">
        </div>
    </div>

    @if($isMoienOrTafsili)
        <div class="col-md-3 col-12">
            <div class="input-group">
                <label style="min-width: auto;" for="account_related_entity">مرتبط با</label>
                <select name="account_related_entity" id="account_related_entity" class="enter-tab">
                    <option value="">نامشخص</option>
                    @foreach(\App\Modules\Accounting\Enums\AccountRelatedEntity::cases() as $relatedEntity)
                        <option {{ isset($node) && $node->account_related_entity == $relatedEntity ? 'selected' : '' }}
                                value="{{ $relatedEntity->value }}">{{ $relatedEntity->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="{{ $isMoienOrTafsili ? 'col-md-3' : 'col-md-4' }} col-12">
        <div class="input-group">
            <label style="min-width: auto;" for="side">بستانکار یا بدهکار</label>
            <select name="side" id="side" class="enter-tab">
                <option value="">بدهکار/بستانکار</option>
                @foreach(\App\Modules\Accounting\Enums\AccountSide::cases() as $side)
                    <option
                        {{ (isset($currentSide) && $currentSide == $side) || (isset($node) && $node->side == $side) ? 'selected' : '' }}
                        value="{{ $side->value }}">{{ $side->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-12">
        <p>توضیحات</p>
        <textarea rows="2" name="description" style="height: auto">{{ $node->description ?? '' }}</textarea>
    </div>

    <div class="col-12">
        <div class="row align-items-center">
            <div class="col-sm-8 col-12">
                <label>
                    <input class="switch" type="checkbox"
                           name="editable" {{ ! isset($node) || $node->editable ? 'checked' : '' }}>
                    قابل ویرایش باشد
                </label>
            </div>
            <div class="col-12 col-sm-4 me-auto d-flex">
                <button class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>
</form>
