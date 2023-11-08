<div class="col-xl-4 col-sm-6">
    <div class="card-enrollment h-100" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
        @if(!empty($enrollment->entity->banner_url))
            <img class="thumbnail mb-2 mb-sm-2 mb-md-0" src="{{ $enrollment->entity->banner_url }}" alt="">
        @endif
        <div class="header mt-auto">
            <div class="icon d-none">
                @if($enrollment->entity->icon_single_color != '')
                    <img src="{{ $enrollment->entity->icon_single_color }}" alt="{{ $enrollment->entity->title }}">
                @else
                    <i class="si-play-circle"></i>
                @endif
            </div>
            <div class="text">
                <span class="title">{{ $enrollment->entity->title }}</span>
                <small class="subtitle">{{$enrollment->entity->mainTeacher()?->full_name }}</small>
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
