<div class="list-row">
    <div class="content">
        <div class="scrollable flex-wrap">
            <div class="title mb-2">
                <span>از : </span>
                <div class="d-flex align-items-center">
                    <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>"
                         alt="{{ $record->from->display_name }}">
                    <div class="list-col me-2">
                        <span class="title">{{ $record->from->display_name }}</span>
                    </div>
                </div>
            </div>
            <div class="title">
                <span>به : </span>
                <div class="d-flex align-items-center">
                    <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>"
                         alt="{{ $record->to->display_name }}">
                    <div class="list-col me-2">
                        <span class="title">{{ $record->to->display_name }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="list-col md">{{ $record->coding->account_id.'.'.$record->coding->account_name }}</div>
        <div class="list-col sm">{{ $record->type->toPersian() }}</div>
        <div class="list-col sm">{{ $record->status->toPersian() }}</div>
        <div class="list-col sm">{{ number_format($record->amount) }} تومان</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.info"></span>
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
    <div class="footer info" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">توضیحات</h4>
            <div>{!! $record->description !!}</div>
        </div>
    </div>
</div>
