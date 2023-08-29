<section>
    <div class="header p-0 card-info sticky-header">
        <div class="tab active">
            <span class="title">آخرین مشاهدات آموزشی</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            @foreach($enrolments as $enrolment)
                @php($meta = json_decode($enrolment->entity->meta, true))
                <div class="col-xxl-4 col-sm-6">
                    <div class="card-enrollment" {{--style="--theme: {{ $meta['color'] ?? '#3C873A' }}"--}}>
                        <div class="header">
                            <div class="icon">
                                <img src="{{ $meta['icon_multi_color'] ?? asset('img/robot.svg') }}"
                                     alt="{{ $enrolment->entity->title }}">
                            </div>
                            <div class="text">
                                <span class="title">{{ $enrolment->entity->title }}</span>
{{--                                <small class="subtitle">{{ FAKER('full_name') }}</small>--}}
                            </div>
                        </div>
                        <div class="progress-section">
                            <small class="subtitle">%{{ $enrolment->progress_percent }}</small>
                            <div class="progress sm">
                                <div style="width: {{ $enrolment->progress_percent.'%' }}"></div>
                            </div>
                        </div>
                        <div class="footer">
                            <a href="#" class="btn transparent-white">
                                <i class="si-menu-r"></i>
                                سرفصل‌ها
                            </a>
                            <div class="separator"></div>
                            <a href="#" class="btn transparent-white">
                                <i class="si-play-circle"></i>
                                ادامه دوره
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="col-xxl-4">
                <div class="card-add-section secondary flex-xxl-column justify-content-center">
                    <i class="si-play-circle-r"></i>
                    <span class="title">{{ $enrolmentsCount - $enrolments->count() }} دوره دیگر</span>
                </div>
            </div>
        </div>
    </div>
</section>
