<div class="card-enrollment h-100"
     style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
    <div class="thumbnail mb-2 mb-sm-2 mb-md-0 {{ empty($enrollment->entity->banner) ? 'theme' : '' }}">
{{--        <img src="{{ !empty($enrollment->entity->banner_url) ? $enrollment->entity->banner_url : Vite::asset('resources/assets/img/thumbnail.png') }}" alt="{{ $enrollment->entity->title }}">--}}
        <img src="{{ get_media_url($enrollment->entity->banner, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::BANNER)) }}" alt="{{ $enrollment->entity->title }}">
        <div class="header">
            <div class="text">
                <span class="title">{{ $enrollment->entity->title }}</span>
            </div>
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
