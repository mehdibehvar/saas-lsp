@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش دپارتمان')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش دپارتمان</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>نام</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group ltr">
                                    <label>Name</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>مدیر</label>
                                    <select name="manger_id" class="select-js-manger_id">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('full_name') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-8 col-md-6 me-auto mt-4">
                                <button type="submit" class="btn-primary w-100">افزودن/ویرایش دپارتمان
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
        $('.select-js-manger_id').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
