@extends('layouts.base')
@section('title', 'ویرایش برند')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.brand.list') => 'برند ها', 'ویرایش برند'])
    @endcomponent
@endsection
@section('content')
    <form id="add_feature" data-jsc="ajax-form"  class="ajax-form dash-content p-0" method="PUT"
        action="{{ safe_route('core.brand.api.admin.v3.brand.update', $brand->id) }}" data-after-success="refresh">
        @csrf
        @method('PUT')
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
        <input type="hidden" name="backurl" value="">
        <div class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
            <section class="parent min-h-fit">
                <div class="header p-0 card-info responsive-md">
                    <div class="item active">
                        <i class="icon si-anchor"></i>
                        <div class="text">
                            <span class="title">ویرایش برند</span>
                        </div>
                    </div>
                    <div class="item py-0 me-auto padding-s">
                        <button type="submit" class="btn-success sm">
                            <i class="si-diskette d-none d-sm-flex"></i>
                            ذخیره
                        </button>
                    </div>
                </div>
                <div class="content padding-x">
                    <div class="row gy-2 gx-4">
                        <div class="col-12">
                            <div class="input-group">
                                <label>عنوان فارسی</label>
                                <input class="ordinary" type="text" name="name_fa"
                                    placeholder="عنوان فارسی را بنویسید..." value="{{ $brand->name_fa }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>english title</label>
                                <input class="ordinary" type="text" name="name_en" placeholder="Write your title..."
                                    value="{{ $brand->name_en }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>slug</label>
                                <input class="ordinary" type="text" name="slug" placeholder="Write your slug..."
                                    value="{{ $brand->slug }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <label for="parent">انتخاب والد</label>
                                <select name="parent_id" id="parent" class="select2">
                                    <option value="" @if (empty($brand) or is_null($brand?->parent_id)) selected="selected" @endif>بدون
                                        والد
                                    </option>
                                    @foreach ($brands as $parentTerm)
                                        <option value="{{ $parentTerm->id }}"
                                            @if ($brand?->parent_id == $parentTerm->id) selected="selected" @endif>
                                            {{ $parentTerm->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <label for="cities">شهر</label>
                                <select name="city_id" id="city" class="select2-standard"
                                    data-ajax_url="{{ safe_route('core.location.city.getForSelect') }}">
                                    @if (isset($brand->city) && !is_null($brand->city))
                                        <option value="{{ $brand->city->id }}" selected="selected">{{ $brand->city->name }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات برند </label>
                            <textarea class="editor" name="description" placeholder="توضیحات برند را وارد کنید">{{ old('description', $brand->description) ?? '' }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="text">
                                <label class="my-3 fw-700"> اطلاعات برند </label>
                            </div>

                            <div id="features-content" class="row">
                                {{-- append feature here --}}
                                @foreach ($contactInfos as $contactInfo)
                                    @relativeInclude('partials._brand_info', ['contactInfo' => $contactInfo])
                                @endforeach
                            </div>

                            <div class="row">
                                {{-- ///add featur button/// --}}
                                <div class="col-12 w-100 d-flex justify-content-end">
                                    <button type="button" id="add-feature" class="btn  bg-success mt-2">
                                        <i class="icon si-plus-r"></i>
                                    </button>
                                    @relativeInclude('partials._add_brand_template')
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
            <section class="parent radius sm min-h-fit full--xl">
                <section class="collapse">
                    <div class="header">
                        <span class="title">لوگوی برند</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            {{-- <div class="col-12">
                                <a class="hoverable" target="_blank" href="{{ $brand->logo }}" data-tooltip="دانلود فایل">
                                    <img class="w-100 border-radius-base" src="{{ $brand->logo }}" alt="دانلود فایل">
                                </a>
                            </div> --}}
                            <div class="col-12">
                                <div id="app">
                                    <v-uploader :simple-uploader="true" thumb-class="full-width" :has-preview="true"
                                        :has-drop-zone="false" clear-media="1" entity-type="core_brands" collection-name="logo"
                                        entity-id="{{ $brand->id }}">
                                    </v-uploader>
                                </div>

                            </div>
                            <div class="col-12">
                                <a href="{{ $brand->logo }}" target="_blank" class="btn btn-success sm w-100">
                                    <i class="si-folder-download"></i>
                                    دانلود فایل
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="collapse">
                    <div class="header">
                        <span class="title">ناظران برند</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    @relativeInclude('partials._brand-supervisor')
                </section>
                <section class="simple p-0">
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        برند اصلی
                        <input type="hidden" class="switch me-2" name="" value="false">
                        <input type="checkbox" class="switch me-2" name="is_main" value="true"
                            {{ $brand->is_main ? 'checked' : '' }}>
                    </label>
                </section>

                <section class="simple ps-2">
                    <label class="title flex-shrink-0">
                        ترتیب قرارگیری
                    </label>
                    <input class="ordinary" type="number" name="order" value="{{ $brand->order }}">
                </section>
            </section>
        </div>
    </form>
@endsection
@section('footer')
    @include('Script::vue-template')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
