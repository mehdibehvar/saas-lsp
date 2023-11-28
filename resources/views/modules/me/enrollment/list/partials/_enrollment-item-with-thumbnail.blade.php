<div class="col-xl-4 col-sm-6">
    <div class="card-enrollment h-100" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
        <div class="thumbnail mb-2 mb-sm-2 mb-md-0 {{ empty($enrollment->entity->banner_url) ? 'theme' : '' }}">
            <img src="{{ !empty($enrollment->entity->banner_url) ? $enrollment->entity->banner_url : Vite::asset('resources/assets/img/thumbnail.png') }}" alt="{{ $enrollment->entity->title }}">
            <div class="header">
                <div class="text">
                    <span class="title">{{ $enrollment->entity->title }}</span>
                    @if(!is_null($enrollment->entity->mainTeacher()?->full_name))
                        <small class="subtitle">{{$enrollment->entity->mainTeacher()?->full_name }}</small>
                        @endif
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
            <a href="{{ $enrollment->entity->chapters_url }}"
               class="btn transparent-white">
                <i class="si-menu-r"></i>
                سرفصل‌ها
            </a>
            <div class="separator"></div>
            <a href="{{ $enrollment->entity->screen_url }}" class="btn transparent-white">
                <i class="si-play-circle"></i>
                ادامه دوره
            </a>
        </div>
    </div>
</div>
