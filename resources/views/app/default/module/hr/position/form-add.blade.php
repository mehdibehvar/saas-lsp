@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش پوزیشن‌ شغلی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-briefcase"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش پوزیشن‌ شغلی</span>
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
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>والد</label>
                                    <select name="parent" class="select-js-parent">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دپارتمان</label>
                                    <select name="department" class="select-js-department">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>مدل شایستگی</label>
                                    <select name="competency_model" class="select-js-competency_model">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <label class="min-w-fit">آیکن</label>
                                    <select name="meta['icon']" class="select-js-icon">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('course_icon') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="input-group">
                                    <label class="min-w-fit">رنگ</label>
                                    <input type="color" name="meta['color']" class="px-0">
                                </div>
                            </div>
                            <div class="line-separator">اطلاعات حقوقی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حداقل حقوق</label>
                                    <input type="text" name="meta['min_salary']" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حداکثر حقوق</label>
                                    <input type="text" name="meta['max_salary']" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>تعداد ساعت کاری</label>
                                    <input type="text" name="meta['working_hours']" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>وظایف</label>
                                    <select name="duties" class="select-js-duties">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5 col-sm-7 me-auto mt-5">
                                <button type="submit" class="btn-primary w-100">افزودن/ویرایش موقعیت شغلی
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
        $('.select-js-parent').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-department').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-competency_model').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-icon').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-duties').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
