<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $node->title }}</span>
            </div>
        </div>
        <div class="list-col sm">{{ $node->code }}</div>
        <div class="list-col sm">{{ $node->type->toPersian() }}</div>
        <div class="list-col sm">{{ $node->bed_or_bes->toPersian() }}</div>
        <div class="list-col sm fs-13">{{ $node->editable ? 'قابل ویرایش' : 'غیرقابل ویرایش' }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('accounting.node.delete', $node->id) }}","header":"حذف نود","message":"آیا قصد دارید این نود را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش نود</h4>
            @relativeInclude('form', ['node' => $node])
        </div>
    </div>
</div>
