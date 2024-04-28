<div class="nestable {{ isset($currentLessonId) && $currentLessonId == $section->lesson_id ? 'active' : '' }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                        <span class="badge-message bg-warning after-none ms-2">{{ $section->order }}</span>
                        <span>
                            <div class="md">
                                <span>محتوا: </span>
                                {{ $section->name_fa }}
                            </div>
                            <small class="subtitle">{{ $section->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
            </div>
            <div class="list-col sm fs-14 fw-700 {{ $section->is_active ? 'text-success' : 'text-danger' }}">
                {{ $section->is_active ? 'فعال' : 'غیرفعال' }}
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-plus-circle op-0"></span>
                <span class="row-icon btn-circle sm si-plus-circle op-0"></span>
                <a class="row-icon btn-circle sm si-edit-3" data-tooltip="ویرایش" href="{{ safe_route('hlms.section.edit', $section->id) }}"></a>
                <span class="row-icon btn-circle sm si-info" data-tooltip="توضیحات" data-jsc="footer.info"></span>
                <a href="" data-tooltip="حذف محتوا" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('hlms.section.delete', $section->id) }}","header":"حذف محتوا","message":"آیا قصد دارید این محتوا را حذف کنید؟","btn":"حذف"}'></a>
            </div>
        </div>
        <div class="footer info" style="display: none;">
            <div class="mt-3">{!! $section->description !!}</div>
        </div>
    </div>
</div>
