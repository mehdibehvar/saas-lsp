<section class="md">
    <div class="header flex-column">
        <div class="title w-100 text-secondary-50">
            <span>لیست جلسات</span>
            <i class="si-column-spacing-r me-auto fw-500 fs-24 text-secondary-85" style="cursor: pointer"
               onclick="toggleClass(this, 'closestsection', 'sm')"></i>
        </div>
        <div class="accordions w-100">
            @foreach($course->modules as $moduleItem)
                <div class="accordion {{ $moduleItem->id == $lesson->module_id ? 'expanded' : '' }}">
                    <div class="label ps-4 py-4">
                        <i class="icon si-folder{{ $moduleItem->id == $lesson->module_id ? '' : '-r' }}"></i>
                        <span class="text">{{ $moduleItem->name_fa }}</span>
                    </div>
                    @foreach($moduleItem->lessons as $lessonItem)
                        <a href="{{ route('hlms.show', ['course' => $course->slug, 'lesson' => $lessonItem->id]) }}"
                           class="px-4 {{ $lessonItem->id == $lesson->id ? 'active' : '' }}">
                            <i class="icon si-chart-bar{{ $lessonItem->id == $lesson->id ? '' : '-r' }}"></i>
                            <span class="text">{{ $lessonItem->name_fa }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
