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
                <a href="{{safe_route('marketing.promotion-position.banner.list',$promotionPosition->id)}}"
                   class="row-icon btn-circle sm si-image-3" data-tooltip="مدیریت بنرهای جایگاه"></a>
            </div>
        </div>
    </div>
</div>
