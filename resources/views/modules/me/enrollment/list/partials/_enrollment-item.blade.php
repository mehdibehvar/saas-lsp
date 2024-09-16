<div class="col-xl-4 col-sm-6">
        <div class="card-enrollment" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
            <div class="header">
                <div class="icon">
{{--                    @if($enrollment->entity->icon_single_color != '')--}}
{{--                        <img src="{{ $enrollment->entity->icon_single_color }}" alt="{{ $enrollment->entity->title }}">--}}
                    @if(get_media_url($enrollment->entity->icon_single_color) != '')
                        <img src="{{ get_media_url($enrollment->entity->icon_single_color) }}" alt="{{ $enrollment->entity->title }}">
                    @else
                        <i class="si-play-circle"></i>
                        @endif
                </div>
                <div class="text">
                    <span class="title">{{ $enrollment->entity->title }}</span>
                    <small class="subtitle">{{$enrollment->entity->mainTeacher->full_name }}</small>
                </div>
            </div>
            <div class="progress-section">
                <small class="subtitle">{{ '٪'.to_persian(($enrollment->progress_percent ?? 0)) }}</small>
                <div class="progress sm">
                    <div style="width: {{ $enrollment->progress_percent.'%' }}"></div>
                </div>
            </div>
            <div class="footer">
                <a href="{{ safe_route('course.chapters', $enrollment->entity->slug) }}"
                   class="btn transparent-white">
                    <i class="si-menu-r"></i>
                    سرفصل‌ها
                </a>
                <div class="separator"></div>
                <a href="{{ safe_route('course.resume', $enrollment->entity->slug) }}" class="btn transparent-white">
                <i class="si-play-circle"></i>
                ادامه دوره
            </a>
        </div>
    </div>
</div>
