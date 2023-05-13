@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('content')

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

                    <div class="col-md-3">
                        <label class="btn sm w-100 position-relative">
                            <i class="si-image-download"></i>
                            کاتالوگ (سایز استاندارد لطفا)
                            <input type="file" name="file" id="catalogue_url" class="d-none">
                        </label>
                    </div>

                    {{--                                <div class="col-12">--}}
                    {{--                                    <textarea name="description" rows="3" placeholder="توضیحات"></textarea>--}}
                    {{--                                </div>--}}
                    <div class="col-md-2">
                        <button type="submit" class="btn-primary px-5 w-100 sm">آپلود کاتالوگ
                        </button>
                    </div>

                    <div class="col-md-1">
                        @if(!is_null($product->catalogue_url))
                            <a class="btn-success w-100 sm" target="_blank"
                               href="{{ $product->catalogue_url }}">دانلود</a>
                        @else
                            <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

</form>

@endsection
