<section class="transparent" id="widget__mentor-topics">
    <div class="row g-0">
        <div class="col-12 col-sm-8 col-md-9 col-xl-9 h-100">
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
                    <a href="http://panel.mg/support/topic/list?status=1" class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                     src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">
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
                    <a href="http://panel.mg/support/topic/list?status=1" class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                     src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">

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
                        <a href="{{site_url('support/topic/list?status=3')}}" class="list-row">
                            <div class="content">
                                <div class="scrollable">
                                    <img class="avatar sm d-none d-sm-inline" title="MGazori" src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">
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
                    <a href="http://panel.mg/support/topic/list?status=5" class="list-row">
                        <div class="content">

                            <div class="scrollable">

                                <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                     src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">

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
                            <span class="subtitle d-none d-lg-flex">AD
                                <span>{{to_persian(5)}}</span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 py-2 py-md-0 sm" style="color: var(--warning);"></i>
                            </span>
                        </div>
                    </a>
                    <a href="http://panel.mg/support/topic/list?status=5" class="list-row">
                        <div class="content">
                            <div class="scrollable">

                                <img class="avatar sm d-none d-sm-inline" title="MGazori"
                                     src="https://www.gravatar.com/avatar/40bbde0e1bf5643f1d7a5c73031eeaa5.jpg?s=80&amp;d=mp&amp;r=g">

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
                                <span class="badge-success-light w-md-100 w-fit">
                                    <i class="si-check-circle py-2 py-md-0"></i>
                                    <span class="d-none d-md-inline">حل شده</span>
                                </span>
                            </div>
                            <span class="subtitle d-none d-lg-flex">
                                <span>{{to_persian(3)}}</span>
                                <i class="si-cross-r"></i>
                                <i class="si-dollar-circle fs-24 text-warning py-2 py-md-0"></i>
                            </span>
                        </div>
                    </a>
                </div>
            </section>
        </div>
        <div class="col-12 col-sm-4 col-md-3 col-xl-3 ">
            <section class="card-info border-end  d-flex justify-content-center h-100 p-2">
                <div
                    class="d-flex flex-column justify-content-between flex-stretch h-100 border border-2 border-danger">
                    <div class="d-flex flex-column gap-2">
                        <a href="http://panel.mg/support/topic/list?status=1">
                            <div class="btn w-100">
                                <label>
                                    <span>تاپیک های باز</span>
                                </label>
                                <div class="border-end pe-2 ps-0">
                                    <span>{{to_persian(rand(1,400))}}</span>
                                </div>
                            </div>
                        </a>
                        <a href="http://panel.mg/support/topic/list?status=3">
                            <div class="btn w-100">
                                <label>
                                    <span>منتظر پاسخ شما</span>
                                </label>
                                <div class="border-end pe-2 ps-0">
                                    <span>{{to_persian(rand(1,100))}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <a href="http://panel.mg/support/topic/list">
                        <div class="btn w-100">
                            <span>همه تاپیک ها</span>
                        </div>
                    </a>
                </div>
            </section>
        </div>
    </div>
</section>
