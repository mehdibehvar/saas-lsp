<section>
    <div class="header p-0 card-info sticky-header">
        <div class="tab active">
            <span class="title">آخرین مشاهدات آموزشی</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            @foreach($enrollments as $enrollment)
                @php($meta = json_decode($enrollment->entity->meta, true))
                <div class="col-xxl-4 col-sm-6">
                    <div class="card-enrollment" {{--style="--theme: {{ $meta['color'] ?? '#3C873A' }}"--}}>
                        <div class="header">
                            <div class="icon">
                                <img src="{{ $meta['icon_multi_color'] ?? asset('img/robot.svg') }}"
                                     alt="{{ $enrollment->entity->title }}">
                            </div>
                            <div class="text">
                                <span class="title">{{ $enrollment->entity->title }}</span>
{{--                                <small class="subtitle">{{ FAKER('full_name') }}</small>--}}
                            </div>
                        </div>
                        <div class="progress-section">
                            <small class="subtitle fa-number">%{{ $enrollment->progress_percent }}</small>
                            <div class="progress sm">
                                <div style="width: {{ $enrollment->progress_percent.'%' }}"></div>
                            </div>
                        </div>
                        <div class="footer">
                            <a href="{{ route('me.enrollment.chapters', $enrollment->entity->slug) }}" class="btn transparent-white">
                                <i class="si-menu-r"></i>
                                سرفصل‌ها
                            </a>
                            <div class="separator"></div>
                            <a href="{{ route('me.enrollment.home', $enrollment->id) }}" class="btn transparent-white">
                                <i class="si-play-circle"></i>
                                ادامه دوره
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="col-xxl-4">
                <a href="{{ route('me.enrollment.list') }}" class="card-add-section secondary flex-xxl-column justify-content-center">
                    <i class="si-play-circle-r"></i>
                    <span class="title fa-number">{{ $enrollmentsCount - $enrollments->count() }} دوره دیگر</span>
                </a>
            </div>
        </div>
    </div>
</section>
