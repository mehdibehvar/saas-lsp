<section>
    <div class="header p-0 card-info sticky-header">
        <div class="tab active">
            <span class="title">آخرین مشاهدات آموزشی</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            <div class="col-xxl-4 col-sm-6">
                <div class="card-enrollment" style="--theme: #3C873A">
                    <div class="header">
                        <div class="icon">
                            <img src="{{ asset('img/demo/language/nodejs.svg') }}"
                                 alt="{{ FAKER('course') }}">
                        </div>
                        <div class="text">
                            <span class="title">{{ FAKER('course') }}</span>
                            <small class="subtitle">{{ FAKER('full_name') }}</small>
                        </div>
                    </div>
                    <div class="progress-section">
                        <small class="subtitle">{{ '٪'.to_persian(rand(1,100)) }}</small>
                        <div class="progress sm">
                            <div style="width: {{ rand(1,100).'%' }}"></div>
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
            <div class="col-xxl-4 col-sm-6">
                <div class="card-enrollment" style="--theme: #3C873A">
                    <div class="header">
                        <div class="icon">
                            <img src="{{ asset('img/demo/language/nodejs.svg') }}"
                                 alt="{{ FAKER('course') }}">
                        </div>
                        <div class="text">
                            <span class="title">{{ FAKER('course') }}</span>
                            <small class="subtitle">{{ FAKER('full_name') }}</small>
                        </div>
                    </div>
                    <div class="progress-section">
                        <small class="subtitle">{{ '٪'.to_persian(rand(1,100)) }}</small>
                        <div class="progress sm">
                            <div style="width: {{ rand(1,100).'%' }}"></div>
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
            <div class="col-xxl-4">
                <div class="card-add-section secondary flex-xxl-column justify-content-center">
                    <i class="si-play-circle-r"></i>
                    <span class="title">۷ دوره دیگر</span>
                </div>
            </div>
        </div>
    </div>
</section>
