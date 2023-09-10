<section>
    <div class="header p-0 card-info sticky-header">
        <div class="tab active">
            <span class="title">دوره های من</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            @foreach($enrollments as $enrollment)
                @php($meta = json_decode($enrollment->entity->meta, true))
                <div class="col-xxl-4 col-sm-6">
                    <div class="card-enrollment" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
                        <div class="header">
                            <div class="icon">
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
            @endforeach
            <div class="col-xxl-4">
                <a href="{{ route('me.enrollment.list') }}" class="card-add-section secondary flex-xxl-column justify-content-center">
                    <i class="si-playlist-play"></i>
                    <span class="title fa-number">مشاهده همه</span>
                </a>
            </div>
        </div>
    </div>
</section>
