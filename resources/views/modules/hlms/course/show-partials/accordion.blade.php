<section class="md transparent pt-3 section-sidebar">
    <section class="mt-5">
        <div class="header flex-column">
            <div class="title w-100 text-secondary-50 padding-x padding-top">
                <span>لیست جلسات</span>
                <i class="btn btn-circle sm icon si-arrow-swap-r me-auto fw-500 fs-24 text-secondary-85"
                   style="cursor: pointer"
                   onclick="toggleClass(this, '.section-sidebar', 'sm')"></i>
            </div>
        </div>
        <div class="content padding-x">
            <div class="padding-x padding-bottom">
                <div class="progress">
                    <span style="width: 57%">۵۷٪</span>
                </div>
            </div>
            <div class="accordions w-100">
                @foreach($course->modules as $moduleItem)
                    <div class="accordion {{ $moduleItem->id == $lesson->module_id ? 'expanded' : '' }}">
                        <div class="label ps-4 py-4">
                            <i class="icon si-folder{{ $moduleItem->id == $lesson->module_id ? '' : '-r' }} {{ $moduleItem->isCompleted($logs) ? 'text-primary' : '' }}"></i>
                            <span class="text">{{ $moduleItem->name_fa }}</span>
                        </div>
                        @foreach($moduleItem->lessons as $lessonItem)
                            <a href="{{ route('hlms.show', ['course' => $course->slug, 'lesson' => $lessonItem->id]) }}"
                               class="px-4 {{ $lessonItem->id == $lesson->id ? 'active custom-info' : '' }}">
                                <i class="icon si-chart-bar{{ $lessonItem->id == $lesson->id ? '' : '-r' }} {{ $lessonItem->isCompleted($logs) ? 'text-primary' : '' }}"></i>
                                <span class="text">{{ $lessonItem->name_fa }}</span>
                                @if($lessonItem->id == $lesson->id)
                                    <small class="info">
                                        @foreach($lesson->sections as $section)
                                            <i class="si-check-circle{{ !$section->isCompleted($logs) ? '-r' : '' }}"></i>
                                        @endforeach
                                    </small>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</section>
