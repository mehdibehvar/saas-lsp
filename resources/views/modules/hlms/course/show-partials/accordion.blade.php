<section class="md">
    <div class="header">
        <span class="title text-secondary-50">لیست جلسات</span>
    </div>
    <div class="content">
        <div class="accordions">
            @foreach($course->modules as $moduleItem)
                <div class="accordion {{ $moduleItem->id == $lesson->module_id ? 'expanded' : '' }}">
                    <div class="label ps-4 py-4">
                        <i class="icon si-chart-bar-r"></i>
                        <span class="text">{{ $moduleItem->name_fa }}</span>
                    </div>
                    @foreach($moduleItem->lessons as $lessonItem)
                        <a href="{{ route('hlms.show', ['courseSlug' => $course->slug, 'lesson' => $lessonItem->id]) }}"
                           class="px-4 {{ $lessonItem->id == $lesson->id ? 'active' : '' }}">
                            <i class="icon si-play-circle"></i>
                            <span class="text">{{ $lessonItem->name_fa }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
