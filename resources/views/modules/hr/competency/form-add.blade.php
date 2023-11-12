@extends('layouts.base')
@section('title', 'افزودن شایستگی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('hr.competency.list')=>'شایستگی ها','افزودن شایستگی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن شایستگی</span>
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
                                    <select name="type" class="select2">
                                        <option></option>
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
@endsection
