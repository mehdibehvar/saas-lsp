<div class="nestable {{ isset($currentLessonId) && $currentLessonId == $lesson->id ? 'active-nestable' : '' }}
            {{ isset($currentModuleId) && $currentModuleId == $lesson->module_id ? 'active' : '' }}">
    <div class="list-row sm grid">
        <div class="content {{ $lesson->sections->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
            <div class="scrollable">
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                        <span class="badge-message bg-success after-none ms-2">{{ $lesson->order }}</span>
                        <span>
                            <div class="md">
                                <span>درس: </span>
                                {{ $lesson->name_fa }}
                            </div>
                            <small class="subtitle">{{ $lesson->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
            </div>
            <div class="list-col sm fs-14 fw-700 {{ $lesson->is_active ? 'text-success' : 'text-danger' }}">
                {{ $lesson->is_active ? 'فعال' : 'غیرفعال' }}
            </div>
            <div class="d-flex align-items-center">
                @if($lesson->sections->count() > 0)
                    <button class="row-icon btn-circle sm si-arrow-bottom-circle"></button>
                @endif
                <a href="{{ route('hlms.show', ['course' => $course->slug, 'lesson' => $lesson->id]) }}"
                   class="row-icon btn-circle sm si-eye" target="_blank" data-tooltip="صفحه نمایش"></a>
                <span class="row-icon btn-circle sm si-plus-circle" data-tooltip="افزودن محتوا" data-jsc="footer.create"></span>
                <span class="row-icon btn-circle sm si-edit-3" data-tooltip="ویرایش" data-jsc="footer.edit"></span>
                <span class="row-icon btn-circle sm si-info" data-tooltip="توضیحات" data-jsc="footer.info"></span>
                <a href="" data-tooltip="حذف درس" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('hlms.lesson.delete', $lesson->id) }}","header":"حذف ماژول","message":"با حذف این درس تمامی محتواهای این درس حذف خواهد شد.","btn":"حذف"}'></a>
            </div>
        </div>
        <div class="footer create">
            @include('modules.hlms.section.partials._section-form', ['section' => null])
        </div>
        <div class="footer edit">
            @relativeInclude('_lesson-form', ['lesson' => $lesson])
        </div>
        <div class="footer info" style="display: none;">
            <div class="mt-3">{!! $lesson->description !!}</div>
        </div>
    </div>
    @if($lesson->sections->count() > 0)
        @foreach($lesson->sections as $section)
            @include('modules.hlms.section.partials._section-item', ['section' => $section])
        @endforeach
    @endif
</div>
