<li class="dd-item" data-id="{{ $node->code }}">
    <div class="dd-handle d-flex">
        <div class="col-3">{{ $node->code.'. '.$node->title }}</div>
        <div class="col-2">{{ $node->type?->toPersian() }}</div>
        <div class="col-2">{{ $node->side?->toPersian() }}</div>
    </div>

    @if($node->editable)
        <i class="si-edit-r action-icon edit-icon" data-target=".edit-box" data-toggle="tooltip" title="ویرایش"></i>
        <div class="box edit-box p-3">@relativeInclude('form', ['node' => $node])</div>
    @endif

    <a href="#" class="si-trash action-icon delete-icon" data-jsc="modal#action-modal"
       data-modal='{"action":"{{ route('accounting.node.delete', $node->code) }}","backurl":"{{ route('accounting.node.list') }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></a>

    @if(! $node->type->is(\App\Modules\Accounting\Enums\CodingNodeType::MOEIN2))
        <i class="si-plus-r action-icon plus-icon" data-target=".add-box"></i>
        <div class="box add-box p-3">
            @relativeInclude('form', [
                'node' => null,
                'currentType' => $node->type->getSubType(),
                'currentCode' => $node->newCode(),
                'parentCode' => $node->code
            ])
        </div>
    @endif

    @if($node->children->count() > 0)
        <i class="si-chevron-left-r action-icon collapse-icon fw-600"></i>
        <ol class="dd-list" style="display: none">
            @foreach($node->children as $child)
                @relativeInclude('nestable-item', ['node' => $child])
            @endforeach
        </ol>
    @endif
</li>
