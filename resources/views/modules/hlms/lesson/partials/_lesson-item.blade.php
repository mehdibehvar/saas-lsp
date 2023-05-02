<div class="nestable">
    <div class="list-row sm grid">
        <div class="content" @if($lesson->sections->count() > 0)onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"@endif>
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
                    <button class="row-icon btn-circle sm si-arrow-bottom-circle"
                            onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')"></button>
                @endif
                <span class="row-icon btn-circle sm si-plus-circle" data-jsc="footer.create"></span>
                <a class="row-icon btn-circle sm si-edit-3" href="{{ route('hlms.lesson.edit', $lesson->id) }}"></a>
                <span class="row-icon btn-circle sm si-info" data-jsc="footer.info"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('hlms.lesson.delete', $lesson->id) }}","header":"حذف ماژول","message":"آیا قصد دارید این ماژول را حذف کنید؟","btn":"حذف"}'></a>
            </div>
        </div>
        <div class="footer create">
            @include('modules.hlms.section.partials._section-form', ['section' => null])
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
