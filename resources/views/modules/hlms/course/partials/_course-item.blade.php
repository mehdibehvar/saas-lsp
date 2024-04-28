<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title md">{{ $course->name_fa }}</span>
                <small class="subtitle">{{ $course->name_en }}</small>
            </div>
        </div>
        <div class="list-col md fs-14 {{ $course->status->toClass() }}">{{ $course->status->toPersian() }}</div>
        <div class="list-col fs-13 md">{{ $course->price ? number_format($course->price) : '' }} تومان</div>
        <div class="d-flex align-items-center">
            <a href="{{ safe_route('hlms.toShow', ['course' => $course->slug]) }}"
               class="row-icon btn-circle sm si-eye" target="_blank" data-tooltip="مشاهده دوره"></a>
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <a href="{{ safe_route('hlms.course.screen', $course->id) }}" class="row-icon btn-circle sm si-playlist-plus-r"></a>
            <a target="_blank" href="{{ safe_route('hlms.course.metadata', $course->id) }}" class="row-icon btn-circle sm si-inbox-out"></a>
            <span class="row-icon btn-circle sm si-info" data-tooltip="توضیحات" data-jsc="footer.info"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حذف دوره" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('hlms.course.delete', $course->id) }}","header":"حذف دوره","message":"با حذف دوره تمامی اطلاعات این دوره حذف خواهد شد، آیا اطمینان دارید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer info" style="display: none;">
        <div class="mt-3">{!! $course->description !!}</div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش جامعه</h4>
            @relativeInclude('_course-form', ['course' => $course])
        </div>
    </div>
</div>
