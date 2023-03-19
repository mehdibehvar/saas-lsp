<div class="list-row">
    <div class="content">
        <div class="scrollable flex-wrap">
            <span class="title">از: {{ $record->from->display_name ?? '' }}</span>
            <span class="title">به : {{ $record->to->display_name ?? '' }}</span>
        </div>
        <div class="list-col md">{{ $record->coding->account_id.'.'.$record->coding->account_name }}</div>
        <div class="list-col sm">{{ $record->type->toPersian() }}</div>
        <div class="list-col sm">{{ $record->status->toPersian() }}</div>
        <div class="list-col sm">{{ number_format($record->amount) }} تومان</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('accounting.record.delete', $record->id) }}","header":"حذف سند","message":"آیا قصد دارید این سند را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش سند</h4>
            @relativeInclude('form', ['record' => $record])
        </div>
    </div>
</div>
