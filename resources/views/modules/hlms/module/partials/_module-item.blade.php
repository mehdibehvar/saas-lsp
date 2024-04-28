<div class="nestable {{ isset($currentModuleId) && $currentModuleId == $module->id ? 'active-nestable' : '' }}">
    <div class="list-row sm grid">
        <div class="content {{ $module->lessons->count() > 0 ? 'nestable-collapse-toggle' : '' }} {{ isset($currentModuleId) && $currentModuleId == $module->id ? 'active' : '' }}">
            <div class="scrollable">
                <div class="list-col lg d-flex">
                    <div class="title fw-700">
                        <span class="badge-message after-none ms-2">{{ $module->order }}</span>
                        <span>
                            <div class="md">
                                <span>ماژول: </span>
                                {{ $module->name_fa }}</div>
                            <small class="subtitle">{{ $module->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
            </div>
            <div class="list-col sm fs-14 fw-700 {{ $module->is_active ? 'text-success' : 'text-danger' }}">
                {{ $module->is_active ? 'فعال' : 'غیرفعال' }}
            </div>
            <div class="d-flex align-items-center">
                @if($module->lessons->count() > 0)
                    <span class="row-icon btn-circle sm si-arrow-bottom-circle"></span>
                @endif
                <span class="row-icon btn-circle sm si-plus-circle" data-tooltip="افزودن درس" data-jsc="footer.create"></span>
                <span class="row-icon btn-circle sm si-edit-3" data-tooltip="ویرایش" data-jsc="footer.edit"></span>
                <span class="row-icon btn-circle sm si-info" data-tooltip="توضیحات" data-jsc="footer.info"></span>
                <span class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حذف ماژول" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('hlms.module.delete', $module->id) }}","header":"حذف ماژول","message":"با حذف این ماژول تمامی درس ها و محتوای های این ماژول حذف خواهد شد. آیا اطمینان دارید؟","btn":"حذف"}'></span>
            </div>
        </div>
        <div class="footer create">
            @include('modules.hlms.lesson.partials._lesson-form', ['lesson' => null])
        </div>
        <div class="footer edit">
            @relativeInclude('_module-form', ['module' => $module])
        </div>
        <div class="footer info" style="display: none;">
            <div class="mt-3">{!! $module->description !!}</div>
        </div>
    </div>
    @if($module->lessons->count() > 0)
        @foreach($module->lessons as $lesson)
            @include('modules.hlms.lesson.partials._lesson-item', ['lesson' => $lesson])
        @endforeach
    @endif
</div>
