<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>"
                 alt="{{ $coding->creator->display_name }}">
            <div class="list-col">
                <span class="title">{{ $coding->creator->display_name }}</span>
            </div>
        </div>
        <div class="list-col lg">{{ $coding->account_name }}</div>
        <div class="list-col md">{{ $coding->account_group->toPersian() }}</div>
        <div class="list-col sm">{{ $coding->account_id }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('accounting.coding.delete', $coding->id) }}","header":"حذف کدینگ","message":"آیا قصد دارید این کدینگ را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش کدتخفیف</h4>
            @relativeInclude('form', ['coupon' => $coding])
        </div>
    </div>
</div>
