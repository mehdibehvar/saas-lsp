<li class="dd-item" data-id="{{ $account->code }}">
    <div class="dd-handle d-flex">
        <div class="col-5">{{ $account->code.'. '.$account->title }}</div>
        <div class="col-2">{{ $account->type?->toPersian() }}</div>
        <div class="col-2">{{ $account->side?->toPersian() }}</div>
    </div>

    @if($account->editable)
        <i class="si-edit-r action-icon edit-icon" data-target=".edit-box" data-toggle="tooltip" title="ویرایش"></i>
        <div class="box edit-box p-3">@relativeInclude('form', ['node' => $account])</div>
    @endif

    <a href="#" class="si-trash action-icon delete-icon" data-jsc="modal#action-modal"
       data-modal='{"action":"{{ route('accounting.account.delete', $account->code) }}","backurl":"{{ route('accounting.account.list') }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></a>

    @if(! $account->type->isTafsili())
        <i class="si-plus-r action-icon plus-icon" data-target=".add-box"></i>
        <div class="box add-box p-3">
            @relativeInclude('form', [
                'node' => null,
                'currentType' => $account->type->getSubType(),
                'currentCode' => $account->newCode(),
                'parentCode' => $account->code
            ])
        </div>
    @endif

    @if($account->children->count() > 0)
        <i class="si-chevron-left-r action-icon collapse-icon fw-600"></i>
        <ol class="dd-list" style="display: none">
            @foreach($account->children as $child)
                @relativeInclude('nestable-item', ['account' => $child])
            @endforeach
        </ol>
    @endif
</li>
