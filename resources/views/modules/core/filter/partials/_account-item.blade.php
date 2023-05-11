<div class="nestable" data-id="{{ $filter->code }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable" onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')">
                <div class="list-col lg">
                <span class="title fw-700">
                    <span class="badge-message after-none ms-2">{{ $filter->code }}</span>
                    {{ $filter->title }}</span>
                </div>
                <i class="separator si-chart-bar-r"></i>
                <div class="list-col sm">
                    <span class="title fw-700">{{ $filter->type?->toPersian() }}</span>
                </div>
                <div class="list-col sm">
                    <span class="title fw-700">{{ $filter->side?->toPersian() }}</span>
                </div>
            </div>
            @if($filter->children->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle" onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"></button>
            @endif
            @if($filter->editable)
                <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footer-edit"></button>
            @endif

            @if(! $filter->type->isTafsili())
                <button class="row-icon btn-circle sm si-plus-circle" data-jsc="footer.footer-tafsili"></button>
            @endif
            <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('accounting.account.delete', $filter->code) }}","backurl":"{{ route('accounting.account.list') }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></a>
        </div>
        @if($filter->editable)
            <div class="footer footer-edit">
                @relativeInclude('form', ['node' => $filter])
            </div>
        @endif
        @if(! $filter->type->isTafsili())
            <div class="footer footer-tafsili">
                @relativeInclude('form', [
                'node' => null,
                'currentType' => $filter->type->getSubType(),
                'currentCode' => $filter->newCode(),
                'parentCode' => $filter->code
                ])
            </div>
        @endif
    </div>

    @if($filter->children->count() > 0)
        @foreach($filter->children as $child)
            @relativeInclude('_account-item', ['account' => $child])
        @endforeach
    @endif

</div>
