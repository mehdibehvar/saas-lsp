<section class="transparent" id="widgetMentorTopics">
    <div class="row g-0">
        <div class="col-12 col-sm-8 col-md-9  h-100">
            <section data-jsc="tabs">
                <div class="header p-0 card-info sticky-header">
                    <div class="tab item active">
                        <span class="title">در انتظار پاسخ شما</span>
                    </div>
                    <div class="tab item">
                        <span class="title">پاسخ داده شده</span>
                    </div>
                    <div class="tab item ">
                        <span class="title">بسته و حل شده</span>
                    </div>


                </div>
                <div class="padding tab-content active">
                    @for($i=1;$i<3;$i++)
                        <a href="#" class="list-row">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                         src="{{ Vite::asset('resources/assets/img/demo/avatar/'.FAKER('avatar'))}}">
                                    <div class="list-col full">
                                        <span class="title md">سوال تستی است</span>
                                        <small class="subtitle">
                                            <span>متخصص php </span>
                                            ,
                                            <span>{{to_persian(12)}} مهر ساعت {{to_persian('17:11')}}</span>
                                        </small>
                                    </div>
                                </div>
                                <div class="list-col ltr  md-fit">
                                <span class="badge-secondary-light min-w-100  w-fit">
                                    <i class="si-folder-open py-2 py-md-0"></i>
                                    <span class="d-none d-md-inline">باز</span>
                                </span>
                                </div>
                                <span class="subtitle d-none d-lg-flex">
                                <span>{{to_persian(5)}}</span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 py-2 py-md-0 sm" style="color: var(--warning);"></i>
                            </span>
                            </div>
                        </a>
                    @endfor
                    <a href="#" class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                     src="{{ Vite::asset('resources/assets/img/demo/avatar/'.FAKER('avatar'))}}">

                                <div class="list-col full">
                                    <span class="title md">اموزش نصب پایتون را داریم؟</span>
                                    <small class="subtitle">
                                        <span>متخصص php </span>
                                        ,
                                        <span>{{to_persian(12)}} مهر ساعت {{to_persian('17:11')}}</span>
                                    </small>
                                </div>
                            </div>
                            <div class="list-col ltr  md-fit">
                                <span class="badge-primary-light min-w-100  w-fit">
                                    <i class="si-email py-2 py-md-0"></i>
                                    <span class="d-none d-md-inline">پاسخ کاربر</span>
                                </span>
                            </div>
                            <span class="subtitle d-none d-lg-flex">
                                <span> {{to_persian(3)}} </span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 text-warning py-2 py-md-0"></i>
                            </span>
                        </div>
                    </a>
                </div>
                <div class="tab-content padding-bottom">
                    @for($i=1;$i<5;$i++)
                        <a href="#" class="list-row">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar sm d-none d-sm-inline" title="MGazori" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.FAKER('avatar'))}}">
                                    <div class="list-col full">
                                        <span class="title md">اموزش نصب پایتون را داریم؟</span>
                                        <small class="subtitle">
                                            <span>متخصص php </span>
                                            ,
                                            <span>{{to_persian(12)}} مهر ساعت {{to_persian('17:11')}}</span>
                                        </small>
                                    </div>
                                </div>
                                <div class="list-col ltr  md-fit">
                                <span class="badge-primary-light min-w-100  w-fit">
                                    <i class="si-email py-2 py-md-0"></i>
                                    <span class="d-none d-md-inline">پاسخ داده شده</span>
                                </span>
                                </div>
                                <span class="subtitle d-none d-lg-flex">
                                <span class="fa-number">3</span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 text-warning py-2 py-md-0"></i>
                            </span>
                            </div>
                        </a>
                    @endfor
                </div>
                <div class="tab-content padding-bottom">
                    @for($i=1;$i<3;$i++)
                        <a href="#" class="list-row">
                            <div class="content">

                                <div class="scrollable">

                                    <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                         src="{{ Vite::asset('resources/assets/img/demo/avatar/'.FAKER('avatar'))}}">

                                    <div class="list-col full">
                                        <span class="title md">سوال تستی است</span>
                                        <small class="subtitle">
                                            <span>متخصص php </span>
                                            ,
                                            <span>{{to_persian(12)}} مهر ساعت {{to_persian('17:11')}}</span>
                                        </small>

                                    </div>
                                </div>
                                <div class="list-col ltr  md-fit">
                                <span class="badge-success-light w-md-100 w-fit">
                                    <i class="si-check-circle py-2 py-md-0"></i>
                                    <span class="d-none d-md-inline">حل شده</span>
                                </span>
                                </div>
                                <span class="subtitle d-none d-lg-flex">
                                <span>{{to_persian(5)}}</span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 py-2 py-md-0 sm" style="color: var(--warning);"></i>
                            </span>
                            </div>
                        </a>
                    @endfor
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-4 col-md-3 ">
            @include('widgets.widget.partials.mentor-topics-sidebar')
        </div>
    </div>
</section>
