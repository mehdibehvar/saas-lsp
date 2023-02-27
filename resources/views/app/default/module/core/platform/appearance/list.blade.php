@extends('app.default.layout.base')
@section('title', 'دیزاین‌سیستم')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-3','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-5 col-9 me-auto">
                    <a href="http://localhost:8080/lms/product/add" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن دیزاین‌سیستم
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <div class="design-system-banner checked ms-4">
                                <div class="banner" style="background: #145DA0"></div>
                                <div class="footer">
                                    <div style="background: #bbb1e0"></div>
                                    <div style="background: #B1D4E0"></div>
                                    <div style="background: #2E8BC0"></div>
                                    <div style="background: #0C2D48"></div>
                                </div>
                            </div>
                            <div class="list-col">
                                <span class="title md">تم لایت مود</span>
                            </div>
                        </div>

                        <label class="btn btn-rounded sm ms-2">
                            <input type="radio" name="active">
                            فعال/غیرفعال
                        </label>
                        <label class="btn btn-rounded sm ms-4">
                            <input type="checkbox" class="switch">
                            قابل انتخاب
                        </label>
                        <a href="{{ route('platform.appearance.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <div class="design-system-banner ms-4">
                                <div class="banner" style="background: #2F5061"></div>
                                <div class="footer">
                                    <div style="background: #dcdcdc"></div>
                                    <div style="background: #F4EAE6"></div>
                                    <div style="background: #4297A0"></div>
                                    <div style="background: #E57F84"></div>
                                </div>
                            </div>
                            <div class="list-col">
                                <span class="title md">تم دارک مود</span>
                            </div>
                        </div>
                        <label class="btn btn-rounded sm ms-2">
                            <input type="radio" name="active">
                            فعال/غیرفعال
                        </label>
                        <label class="btn btn-rounded sm ms-4">
                            <input type="checkbox" class="switch">
                            قابل انتخاب
                        </label>
                        <a href="{{ route('platform.appearance.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <div class="design-system-banner ms-4">
                                <div class="banner" style="background: #D6AD60"></div>
                                <div class="footer">
                                    <div style="background: #d5f4d0"></div>
                                    <div style="background: #F4EBD0"></div>
                                    <div style="background: #B68D40"></div>
                                    <div style="background: #122620"></div>
                                </div>
                            </div>
                            <div class="list-col">
                                <span class="title md">تم شبنم آبی عمیق</span>
                            </div>
                        </div>
                        <label class="btn btn-rounded sm ms-2">
                            <input type="radio" name="active">
                            فعال/غیرفعال
                        </label>
                        <label class="btn btn-rounded sm ms-4">
                            <input type="checkbox" class="switch">
                            قابل انتخاب
                        </label>
                        <a href="{{ route('platform.appearance.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <div class="design-system-banner ms-4">
                                <div class="banner" style="background: #83BDC0"></div>
                                <div class="footer">
                                    <div style="background: #def0ec"></div>
                                    <div style="background: #F0E1DE"></div>
                                    <div style="background: #F7C9B6"></div>
                                    <div style="background: #549BAD"></div>
                                </div>
                            </div>
                            <div class="list-col">
                                <span class="title md">تم تابستان اسپلش</span>
                            </div>
                        </div>
                        <label class="btn btn-rounded sm ms-2">
                            <input type="radio" name="active">
                            فعال/غیرفعال
                        </label>
                        <label class="btn btn-rounded sm ms-4">
                            <input type="checkbox" class="switch">
                            قابل انتخاب
                        </label>
                        <a href="{{ route('platform.appearance.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                </div>
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            <div class="design-system-banner ms-4">
                                <div class="banner" style="background: #071330"></div>
                                <div class="footer">
                                    <div style="background: #e1e8ee"></div>
                                    <div style="background: #C3CEDA"></div>
                                    <div style="background: #738FA7"></div>
                                    <div style="background: #0C4160"></div>
                                </div>
                            </div>
                            <div class="list-col">
                                <span class="title md">تم جزر و مد</span>
                            </div>
                        </div>
                        <label class="btn btn-rounded sm ms-2">
                            <input type="radio" name="active">
                            فعال/غیرفعال
                        </label>
                        <label class="btn btn-rounded sm ms-4">
                            <input type="checkbox" class="switch">
                            قابل انتخاب
                        </label>
                        <a href="{{ route('platform.appearance.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
