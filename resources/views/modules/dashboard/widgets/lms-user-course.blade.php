<section>
    <div class="header p-0 card-info sticky-header">
        <div class="tab active">
            <span class="title">آخرین مشاهدات آموزشی</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            <div class="col-xxl-4 col-sm-6">
                <div class="card bg-primary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                    <div class="header bg-primary-10 pb-0">
                        {{ FAKER('course') }}
                    </div>
                    <div>
                        <div class="row justify-content-between align-items-center">
                            <div class="col-6">
                                <a href="#" class="btn-primary sm w-100">
                                    <i class="fs-18 si-menu-r"></i>
                                    سرفصل‌ها
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="btn sm w-100">
                                    <i class="fs-18 si-play-circle"></i>
                                    ادامه‌دوره
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="footer flex-column bg-primary-15 padding-y align-items-start">
                        <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                        <div class="progress lg bg-white">
                            <span style="width:{{ rand(1,100).'%' }}"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-4 col-sm-6">
                <div class="card bg-primary-10 pb-0 gap-3 overflow-hidden border-radius-base">
                    <div class="header bg-primary-10 pb-0">
                        {{ FAKER('course') }}
                    </div>
                    <div>
                        <div class="row justify-content-between align-items-center">
                            <div class="col-6">
                                <a href="#" class="btn-primary sm w-100">
                                    <i class="fs-18 si-menu-r"></i>
                                    سرفصل‌ها
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="btn sm w-100">
                                    <i class="fs-18 si-play-circle"></i>
                                    ادامه‌دوره
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="footer flex-column bg-primary-15 padding-y align-items-start">
                        <span class="subtitle pb-2">{{ 'میزان پیشرفت من: ('.to_persian(rand(1,100)).'٪)' }}</span>
                        <div class="progress lg bg-white">
                            <span style="width:{{ rand(1,100).'%' }}"></span>
                        </div>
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
