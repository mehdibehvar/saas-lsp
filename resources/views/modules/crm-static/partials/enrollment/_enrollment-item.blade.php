<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ get_media_url($product->icon_single_color) ?? FAKER('course_icon') }}" style="color: <?=COLOR_MAKER() ?>"></i>
            <div class="list-col md">
                <small class="subtitle"> (مجازی - دوره آموزشی)
                </small>
                <span class="title">{{ FAKER('course') }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="subtitle">{{ FAKER('price') }} تومان</span>
            </div>
            <div class="list-col">
                <small class="subtitle">seo:google</small>
                <small class="title">{{ FAKER('date') }}</small>
            </div>
        </div>
        <a href="#" class="row-icon btn-circle sm si-chart-line" data-tooltip="مشاهده آمار"></a>
    </div>
</div>
