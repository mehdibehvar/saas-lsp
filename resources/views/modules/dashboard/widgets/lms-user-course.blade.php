<section data-jsc="tabs">
    <div class="header card-info p-0">
        <a class="item active">
            <span class="title">دوره های من</span>
        </a>
        <a class="item">
            <span class="title">رایگان برای من</span>
        </a>
    </div>
    <div class="padding tab-content active">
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
    <div class="padding tab-content">
        <div class="row align-items-stretch">
            <div class="col-12">
                <span class="t-title mb-4">
                    <i class="si-alert-circle"></i>
                    دوره‌های زیر بصورت رایگان برای نقش کاربری شما قابل ثبت‌نام است.
                </span>
            </div>
            <div class="col-xxl-4 col-sm-6">
                <div class="card-enrollment success" style="--theme: #464989">
                    <div class="header">
                        <div class="icon">
                            <img src="https://up.7learn.com/dev/s/2023/07/php(2)-15Ye.svg" alt="الگوهای طراحی حرفه ای - PHP">
                        </div>
                        <div class="text">
                            <span class="title">الگوهای طراحی حرفه ای - PHP</span>
                            <small class="subtitle">لقمان آوند</small>
                        </div>
                    </div>
                    <div>
                        <span class="t-title">ارزش دوره: ۲ میلیون تومان</span>
                    </div>
                    <div class="footer">
                        <button href="#" class="btn-success w-100">
                            <i class="si-gift-r"></i>
                            ثبت نام رایگان
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
