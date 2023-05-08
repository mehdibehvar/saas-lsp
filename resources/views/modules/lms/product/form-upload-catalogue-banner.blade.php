@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('content')

    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن کاتالوگ و بنر</span>
                    </div>
                </div>
            </div>
            <div class="line-separator p-5">
                آپلود کاتالوگ
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.catalogue.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="">
                                        <label>عنوان</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        کاتالوگ (سایز استاندارد لطفا)
                                        <input type="file" name="file" id="catalogue_url" class="d-none">
                                    </label>
                                </div>

                                {{--                                <div class="col-12">--}}
                                {{--                                    <textarea name="description" rows="3" placeholder="توضیحات"></textarea>--}}
                                {{--                                </div>--}}
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">آپلود کاتالوگ</button>

                                @if(!is_null($product->catalogue_url))
                                    <a class="btn-success" target="_blank"
                                       href="{{ $product->catalogue_url }}">دانلود</a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </form>

            <div class="line-separator p-5">
                آپلود بنر
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.banner.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
                  data-after-success="refresh"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-12 padding-y">
                        <div class="row flex-column">

                            <div class="row align-items-center">

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="">
                                        <label>عنوان</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="btn sm w-100 position-relative">
                                        <i class="si-image-download"></i>
                                        بنر (سایز استاندارد لطفا)
                                        <input type="file" name="file" id="banner_file" class="d-none">
                                    </label>
                                </div>

                                <div id="benner-container">
                                    <img class="mt-3 radius-3" height="100"
                                         src="{{ $product->banner_url }}" alt="">
                                </div>

                                {{--                                <div class="col-12">--}}
                                {{--                                    <textarea name="description" rows="3" placeholder="توضیحات"></textarea>--}}
                                {{--                                </div>--}}
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">آپلود بنر</button>

                                @if(!is_null($product->banner_url))
                                    <a class="btn-success" target="_blank" href="{{ $product->banner_url }}">دانلود</a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </form>

        </section>
    </div>

@endsection

@section('footer')
    @include('Script::magic-suggest')
    @include('Script::date-picker')
@endsection
