@extends('layouts.base')
@section('title', 'ایمپورت دسته جمعی دانشجویان')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.enrollment.list')=>'دانشجویان','ایمپورت دسته جمعی دانشجویان'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-4">
                    <a href="{{ asset('template/import/enrollment.csv') }}" class="btn-success sm w-100">
                        <i class="si-import-r icon"></i>
                        <span class="d-none d-sm-inline">دانلود فایل نمونه</span>
                    </a>
                </div>
            </div>
            <div class="content padding">
                @if(!empty($newEnrollments))
                    <div class="col-12">
                        <h4 class="text-success">{{ sizeof($newEnrollments) }} دانشجوی جدید ایجاد شد.</h4>
                    </div>
                @endif
                <form class="ajax-form mt-2" method="post"
                      action="{{ safe_route('lms.enrollment.import', ['type' => request()->get('type'), 'menu' => request()->get('menu')]) }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="col-12 mb-3">
                        <h4 class="text-warning">در صورتی که در فایل آپلود شده حتی یک کاربر و یا یک دوره وجود نداشته
                            باشد هیچ
                            ایمپورتی انجام
                            نمی‌شود.</h4>
                    </div>
                    <div class="col-md-3">
                        <label class="btn sm w-100 position-relative">
                            <i class="si-file-upload-r"></i>
                            فایل csv
                            <input type="file" name="file" class="d-none" required="required">
                        </label>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">آپلود دسته جمعی دانشجویان</button>
                        </div>
                    </div>
                </form>
                @if($errors->any())
                    <div class="padding text-danger">
                        لطفا خطاهای زیر را برطرف کرده و مجددا تلاش نمایید
                        <ul>
                            {!!  implode('', $errors->all('<li class="text-danger">:message</li>'))  !!}
                        </ul>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
