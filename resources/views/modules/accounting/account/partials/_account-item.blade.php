<div class="nestable mb-2" data-id="{{ $account->code }}">
    <div class="list-row sm grid">
        <div class="content {{ $account->children->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
            <div class="scrollable">
                <div class="list-col lg">
                    <div class="title fw-700">
                        <span class="badge-message after-none ms-2" data-tooltip="UniqueId: {{ $account->id }}">{{ $account->code }}</span>
                        <span>{{ $account->title }}</span>
                    </div>
                </div>
                <i class="separator si-chart-bar-r"></i>
                <div class="list-col sm">
                    <span class="title fw-700">{{ $account->type?->toPersian() }}</span>
                </div>
                <div class="list-col sm">
                    <span class="title fw-700">{{ $account->side?->toPersian() }}</span>
                </div>
            </div>
            @if($account->children->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle"></button>
            @endif
            @if($account->editable)
                <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footer-edit"></button>
            @endif

            @if(! $account->type->isTafsili())
                <button class="row-icon btn-circle sm si-plus-circle" data-jsc="footer.footer-tafsili"></button>
            @endif
            <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('accounting.account.delete', $account->code) }}","backurl":"{{ safe_route('accounting.account.list') }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></a>
        </div>
        @if($account->editable)
            <div class="footer footer-edit">
                @relativeInclude('form', ['node' => $account])
            </div>
        @endif
        @if(! $account->type->isTafsili())
            <div class="footer footer-tafsili">
                @relativeInclude('form', [
                'node' => null,
                'currentType' => $account->type->getSubType(),
                'currentCode' => $account->newCode($accountCodes),
                'parentId' => $account->id,
                'currentSide' => $account->side,
                ])
            </div>
        @endif
    </div>

    @if($account->children->count() > 0)
        @foreach($account->children as $child)
            @relativeInclude('_account-item', ['account' => $child])
        @endforeach
    @endif

</div>
