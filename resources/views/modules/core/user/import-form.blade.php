@extends('layouts.base')
@section('title', 'ایمپورت دسته جمعی کاربران')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.user.list') => 'کاربران','ایمپورت دسته جمعی کاربران'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-4">
                    <a href="{{ asset('template/import/users.csv') }}" class="btn-success sm w-100">
                        <i class="si-import-r icon"></i>
                        <span class="d-none d-sm-inline">دانلود فایل نمونه</span>
                    </a>
                </div>
            </div>
            <div class="content padding">
                @if(session('message'))
                    <div class="col-12">
                        <h4 class="text-success">{{ session('message') }}</h4>
                    </div>
                @endif
                <form class="ajax-form mt-2" method="post" action="{{ safe_route('core.user.import') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="col-12 mb-3">
                        <h4 class="text-warning">در صورتی که کاربر تکراری باشد، مجددا ایمپورت نخواهد شد.</h4>
                    </div>
                    <div class="row d-flex align-items-center">
                        <div class="col-md-3">
                            <div class="input-group">
                                <label>
                                    نقش کاربری
                                </label>
                                <select name="position" class="select2 sm" data-placeholder="نقش کاربری..."
                                        required="required">
                                    <option value=""></option>
                                    @foreach($availablePositions as $position)
                                        <option value="{{ $position->name_en }}">{{ $position->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="btn w-100 position-relative">
                                <i class="si-file-upload-r"></i>
                                فایل csv
                                <input type="file" name="file" class="d-none" required="required">
                            </label>
                        </div>
                        <div class="col-md-2">
                            <label class="position-relative">
                                موبایل‌ها تایید شده است
                                <input type="checkbox" name="mobile_status" value="verified">
                            </label>
                        </div>
                        <div class="col-md-2">
                            <label class="position-relative">
                                ایمیل‌ها تایید شده است
                                <input type="checkbox" name="email_status" value="verified">
                            </label>
                        </div>
                        <div class="col-md-3 my-3 align-items-center">
                            <div class="col-12">
                                <button type="submit" class="btn-primary px-5">آپلود و ایجاد دسته جمعی کاربران</button>
                            </div>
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
