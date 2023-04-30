<div class="nestable" data-id="{{ $account->code }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable" @if($community->children->count() > 0) onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"@endif>
                <div class="list-col lg">
                <span class="title fw-700">
                    <span class="badge-message after-none ms-2">{{ $account->code }}</span>
                    {{ $account->title }}</span>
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
                <button class="row-icon btn-circle sm si-arrow-bottom-circle" onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"></button>
            @endif
            @if($account->editable)
                <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footer-edit"></button>
            @endif

            @if(! $account->type->isTafsili())
                <button class="row-icon btn-circle sm si-plus-circle" data-jsc="footer.footer-tafsili"></button>
            @endif
            <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('accounting.account.delete', $account->code) }}","backurl":"{{ route('accounting.account.list') }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></a>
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
                'currentCode' => $account->newCode(),
                'parentCode' => $account->code
                ])
            </div>
        @endif
    </div>

    @if($account->children->count() > 0)
        @foreach($account->children as $child)
            @relativeInclude('nestable-item', ['account' => $child])
        @endforeach
    @endif

</div>
