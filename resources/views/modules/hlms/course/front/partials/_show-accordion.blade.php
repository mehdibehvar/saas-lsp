<section class="md parent">
    <section class="section-chapters sticky-top scrollable padding-bottom" style="top: var(--base-gutter);">
        <div class="card-info sticky-top bg-white w-100 py-2">
            <div class="item padding-x ms-auto">
                <i class="icon si-chart-bar"></i>
                <span class="text">
                                <span class="title">{{ $course['name_fa'] }}</span>
                            </span>
            </div>
            @include('Component::progress-circle', ['percent' => $course->userProgress(auth()->id())])
        </div>
        <div class="accordions hoverable-accordions">

            @foreach($course->modules as $moduleItem)
                <div class="accordion {{ $moduleItem->id == $lesson->module_id ? 'expanded' : '' }}">
                    <div class="label p-4 border-radius-0">
                        <i class="icon si-folder{{ $moduleItem->id == $lesson->module_id ? '' : '-r' }} {{ $moduleItem->isCompleted($logs) ? 'text-primary' : '' }}"></i>
                        <span class="text">{{ $moduleItem->name_fa }}</span>
                    </div>
                    @foreach($moduleItem->lessons as $lessonItem)
                        @php($previousLesson = $moduleItem->previousLesson($lessonItem))
                        @if(!$course->is_sequential || $lessonItem->isCompleted($logs) || ($previousLesson && $previousLesson->isCompleted($logs)))
                            <a href="{{ safe_route('hlms.show', ['course' => $course->slug, 'lesson' => $lessonItem->id]) }}"
                               class="px-4 border-radius-0 {{ $lessonItem->id == $lesson->id ? 'active custom-info' : '' }}">
                                <i class="icon si-chart-bar{{ $lessonItem->id == $lesson->id ? '' : '-r' }} {{ $lessonItem->isCompleted($logs) ? 'text-primary' : '' }}"></i>
                                <span class="text">{{ $lessonItem->name_fa }}</span>
                                @if($lessonItem->id == $lesson->id)
                                    <small class="info pe-4 me-2">
                                        @foreach($lesson->sections as $section)
                                            <i class="sm si-record{{ !$section->isCompleted($logs) ? '-r' : '' }}"></i>
                                        @endforeach
                                    </small>
                                @endif
                            </a>
                        @else
                            <span class="px-4 border-radius-0 {{ $lessonItem->id == $lesson->id ? 'active custom-info' : 'text-secondary-50' }}">
                                <i class="icon si-chart-bar{{ $lessonItem->id == $lesson->id ? '' : '-r' }} {{ $lessonItem->isCompleted($logs) ? 'text-primary' : '' }}"></i>
                                <span class="text">{{ $lessonItem->name_fa }}</span>
                                @if($lessonItem->id == $lesson->id)
                                    <small class="info pe-4 me-2">
                                        @foreach($lesson->sections as $section)
                                            <i class="sm si-record{{ !$section->isCompleted($logs) ? '-r' : '' }}"></i>
                                        @endforeach
                                    </small>
                                @endif
                            </span>
                        @endif
                    @endforeach
                </div>
            @endforeach

        </div>
    </section>
</section>
