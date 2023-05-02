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
            <form class="content padding ajax-form" method="post"
                  action="{{ route('lms.product.catalogue-and-banner.upload', $product->id) }}"
                  data-jsc="ajax-form"
                  enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row flex-column">


                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="input">
                                        <label>آدرس بنر (سایز استاندارد لطفا)</label>
                                        <input type="file" name="banner" id="banner_file" class="ltr">
                                    </div>
                                    <span>{{ $product->banner_url }}</span>
                                </div>
                                <div class="col-md-6">
                                    <div class="input">
                                        <label>کاتالوگ pdf دوره</label>
                                        <input type="file" name="catalogue" id="catalogue_file" class="ltr">
                                    </div>
                                    <span>{{ $product->catalogue_url }}</span>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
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
