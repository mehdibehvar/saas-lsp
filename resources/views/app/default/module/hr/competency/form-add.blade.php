@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش مدل شایستگی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-briefcase"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش مدل شایستگی</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="line-separator first">اطلاعات پایه</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group ltr">
                                    <label>Name</label>
                                    <input type="text" name="name_en">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع</label>
                                    <select name="type" class="select-js-type">
                                        <option value="management">مدیریت</option>
                                        <option value="hard_skill">مهارت‌های سخت</option>
                                        <option value="soft_skill">مهارت‌های نرم</option>
                                        <option value="personality">شخصیت</option>
                                    </select>
                                </div>
                            </div>
                            <div class="line-separator">مدیریت سوالات مدل شایستگی</div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="list-row-simple collapse collapsed m-0 mb-4">
                                        <input type="hidden" name="type" value="category">
                                        <div class="row align-items-center">
                                            <div class="col-sm-9">
                                                <div class="input">
                                                    <input type="text" name="name_fa">
                                                    <label>عنوان سوال</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <button class="w-100 btn-success" type="submit">افزودن</button>
                                            </div>
                                        </div>
                                    </div>
                                    @for($i=1;$i<=22;$i++)
                                        @relativeInclude('partials._competency-question-item')
                                    @endfor
                                </div>
                            </div>
                            <div class="col-md-5 col-sm-7 me-auto mt-5">
                                <button type="submit" class="btn-primary w-100">افزودن/ویرایش مدل شایستگی
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-type').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
