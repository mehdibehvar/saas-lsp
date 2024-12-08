<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700">
                        <span>
                            <div class="md">{{ $seriesItem->title_fa }}</div>
                            <small class="subtitle">{{ $seriesItem->title_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-14 fw-700 text-secondary">
                    <span class="text-secondary-20">نوع : </span>
                    {{ $seriesItem->type->toPersian() }}
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-14 fw-700 text-secondary">
                    <span class="text-secondary-20">تعداد : </span>
                    {{ $seriesItem->posts_count }}
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3-r" data-jsc="footer.edit-form"
                      data-tooltip="ویرایش"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash-r" data-tooltip="حدف"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('cms.api.admin.v3.series.delete', $seriesItem) }}","header":"حذف سری", "message":"آیا قصد دارید این سری را حذف کنید؟","btn":"حذف","method":"delete"}'>
                </a>
                <a href="{{safe_route('cms.series.list', ['series' => $seriesItem->id])}}"
                   class="row-icon ha-show btn-circle sm si-playlist-plus-r" data-tooltip="مدیریت مقالات">
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش سری</h4>
                @relativeInclude('_series-form', ['series' => $seriesItem])
            </div>
        </div>
    </div>
</div>
