@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش شایستگی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش شایستگی</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-4 col-lg-6">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group ltr">
                                    <label>Latin Name</label>
                                    <input type="text" name="name_en">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>نوع</label>
                                    <select name="type" class="select-js-type">
                                        <option value="personality">شخصیت</option>
                                        <option value="soft_skill">مهارت نرم</option>
                                        <option value="hard_skill">مهارت سخت</option>
                                        <option value="management">مدیریت</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-sm-5 me-auto mt-4">
                                        <button type="submit" class="btn-primary w-100">
                                            ذخیره
                                            <i class="si-arrow-left-r"></i>
                                        </button>
                                    </div>
                                </div>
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
        $('.select-js-manger_id').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-color').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-icon').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
