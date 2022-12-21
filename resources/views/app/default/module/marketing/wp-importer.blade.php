@extends('app.default.layout.base')
@section('title', 'wp-importer')
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">محتوای شما در سایت وردپرسی</span>
                    </div>
                </div>
            </div>
            <div class="content padding-y">
                <form method="post" action="/" class="list-row-simple collapse collapsed mb-5">
                    <div class="row align-items-center">
                        <div class="col-md-5 col-sm-6">
                            <div class="input-group ltr">
                                <label>Wordpress Domain</label>
                                <input type="text" name="name_fa" placeholder="https://www.7learn.com">
                            </div>
                        </div>
                        <div class="col-md-5 col-sm-6">
                            <div class="input-group ltr">
                                <label>API Key</label>
                                <input type="text" name="name_fa">
                            </div>
                        </div>
                        <div class="col-md-2 col-5">
                            <button class="w-100 btn-success" type="submit">شروع استخراج</button>
                        </div>
                    </div>
                </form>
                <div class="list-row timeline imported">
                    <div class="content">
                        <div class="scrollable">
                            <div class="list-col">
                                <span class="title fw-700">کاربران</span>
                            </div>
                            <i class="separator si-users-r"></i>
                            <div class="list-col sm">
                                <span class="title fw-700"><?=PERSIAN_NUMBER(rand(40,100)).' مورد' ?></span>
                            </div>
                        </div>
                        <a href="#" class="btn sm ms-2">
                            خروجی اکسل
                            <i class="si-arrow-bottom-r"></i>
                        </a>
                        <a href="#" class="btn-success sm">
                            ایمپورت شد
                            <i class="si-check-r"></i>
                        </a>
                    </div>
                </div>
                <div class="list-row timeline imported">
                    <div class="content">
                        <div class="scrollable">
                            <div class="list-col">
                                <span class="title fw-700">دسته بندی</span>
                            </div>
                            <i class="separator si-folder-r"></i>
                            <div class="list-col sm">
                                <span class="title fw-700"><?=PERSIAN_NUMBER(rand(40,100)).' مورد' ?></span>
                            </div>
                        </div>
                        <a href="#" class="btn sm ms-2">
                            خروجی اکسل
                            <i class="si-arrow-bottom-r"></i>
                        </a>
                        <a href="#" class="btn-outline-success sm spinner-left success">
                            در حال ایمپورت
                        </a>
                    </div>
                </div>
                <div class="list-row timeline">
                    <div class="content">
                        <div class="scrollable">
                            <div class="list-col">
                                <span class="title fw-700">برچسب</span>
                            </div>
                            <i class="separator si-tag-2-r"></i>
                            <div class="list-col sm">
                                <span class="title fw-700"><?=PERSIAN_NUMBER(rand(40,100)).' مورد' ?></span>
                            </div>
                        </div>
                        <a href="#" class="btn sm">
                            خروجی اکسل
                            <i class="si-arrow-bottom-r"></i>
                        </a>
                    </div>
                </div>
                <div class="list-row timeline">
                    <div class="content">
                        <div class="scrollable">
                            <div class="list-col">
                                <span class="title fw-700">پست</span>
                            </div>
                            <i class="separator si-note-text-r"></i>
                            <div class="list-col sm">
                                <span class="title fw-700"><?=PERSIAN_NUMBER(rand(40,100)).' مورد' ?></span>
                            </div>
                        </div>
                        <a href="#" class="btn sm">
                            خروجی اکسل
                            <i class="si-arrow-bottom-r"></i>
                        </a>
                    </div>
                </div>
                <div class="list-row timeline">
                    <div class="content">
                        <div class="scrollable">
                            <div class="list-col">
                                <span class="title fw-700">نظر</span>
                            </div>
                            <i class="separator si-comment-text-r"></i>
                            <div class="list-col sm">
                                <span class="title fw-700"><?=PERSIAN_NUMBER(rand(40,100)).' مورد' ?></span>
                            </div>
                        </div>
                        <a href="#" class="btn sm">
                            خروجی اکسل
                            <i class="si-arrow-bottom-r"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection
