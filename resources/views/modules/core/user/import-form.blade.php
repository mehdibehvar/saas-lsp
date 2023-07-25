@extends('layouts.base')
@section('title', 'ایمپورت دسته جمعی کاربران')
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
                <form class="ajax-form mt-2" method="post" action="{{ route('core.user.import') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-3">
                        <label class="btn sm w-100 position-relative">
                            <i class="si-file-upload-r"></i>
                            فایل csv
                            <input type="file" name="file" class="d-none">
                        </label>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">آپلود و ایجاد دسته جمعی کاربران</button>
                        </div>
                    </div>
                </form>

                @section('footer')
                    @include('Script::date-picker')
                    <script>
                        $(document).ready(function () {
                            $('textarea.pretty-json').each(function (index, element) {
                                let ugly = element.value,
                                    obj = JSON.parse(ugly),
                                    pretty = JSON.stringify(obj, undefined, 4);
                                element.value = pretty;
                            })
                        })
                    </script>
                @endsection


            </div>
        </section>
    </div>
@endsection
