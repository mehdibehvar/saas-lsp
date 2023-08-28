<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                        <span>
                            <div class="md">{{ $promotionPosition->name_fa }}</div>
                            <small class="subtitle">{{ $promotionPosition->name_en }}</small>
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{route('marketing.promotion-position.banner.list',$promotionPosition->id)}}"
                   class="row-icon btn-circle sm si-image-3" data-tooltip="مدیریت بنرهای جایگاه"></a>
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('marketing.promotion-position.delete', $promotionPosition->id) }}","header":"حذف وضعیت","message":"آیا قصد دارید این جایگاه پروموشن را حذف کنید؟","btn":"حذف"}'>
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش جایگاه پروموشن</h4>
                @relativeInclude('_promotion-position-form', compact('promotionPosition'))
            </div>
        </div>
    </div>
</div>
