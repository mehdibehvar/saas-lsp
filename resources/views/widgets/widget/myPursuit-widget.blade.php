<section class="transparent" id="widget__mentor-topics">
    <div class="row g-0">
        <div class="col-12  h-100">
            <section data-jsc="tabs">
                <div class="header p-0 card-info sticky-header">
                    <div class="tab item active">
                        <span class="title">تسک های پیش رو</span>
                    </div>
                    <div class="tab item">
                        <span class="title">تسک های موفق</span>
                    </div>

                </div>
                <div class="padding tab-content active">
                    <div class="list-row sm grid">
                       @for($i=0;$i<4;$i++)
                            <div class="content">
                                <div class="scrollable">
                                    <i class="icon si-user-circle-r text-success sm ms-1"></i>
                                    <div class="list-col md">
                                    <span class="title">
                                        {{faker('full_name')}}
                                    <small class="subtitle me-1">{{faker('mobile')}}</small>
                                    </span>
                                        <small class="subtitle"> دوره متخصص پایتون </small>
                                    </div>
                                    <div class="separator"></div>
                                    <div class="list-col w-fit">
                                        <span class="title md">{{to_persian(rand(1,10))}} پیگیری</span>
                                        <span class="subtitle"> آخرین پیگیری: {{faker('date')}} </span>
                                    </div>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col w-fit">
                                <span class="subtitle d-none d-md-inline">
                                    {{to_persian(rand(10,60))}} دقیقه دیگر
                                </span>
                                </div>
                                <div class="list-col w-fit">
                            <span class="badge-primary-light w-md-100 w-fit">
                                در حال مذاکره
                            </span>
                                </div>
                            </div>
                       @endfor
                    </div>
                </div>

                <div class="tab-content padding-bottom">
                    <div class="list-row sm grid">
                        @for($i=0;$i<4;$i++)
                            <div class="content">
                                <div class="scrollable">
                                    <i class="icon si-user-circle-r text-success sm ms-1"></i>
                                    <div class="list-col md">
                                    <span class="title">
                                        {{faker('full_name')}}
                                    <small class="subtitle me-1">{{faker('mobile')}}</small>
                                    </span>
                                        <small class="subtitle"> دوره متخصص پایتون </small>
                                    </div>
                                    <div class="separator"></div>
                                    <div class="list-col w-fit">
                                        <span class="title md">{{to_persian(rand(1,10))}} پیگیری</span>
                                        <span class="subtitle"> آخرین پیگیری: {{faker('date')}} </span>
                                    </div>
                                </div>
                                <div class="separator d-none d-md-inline"></div>
                                <div class="list-col w-fit">
                                <span class="subtitle d-none d-md-inline">
                                    {{to_persian(rand(10,60))}} دقیقه دیگر
                                </span>
                                </div>
                                <div class="list-col w-fit">
                            <span class="badge-success-light w-md-100 w-fit">
                                موفق
                            </span>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

            </section>
        </div>
    </div>
</section>
