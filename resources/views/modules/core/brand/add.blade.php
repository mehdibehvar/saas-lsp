@extends('layouts.base')
@section('title', 'افزودن برند')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.brand.list')=>'برند ها','افزودن برند'])
    @endcomponent
@endsection
@section('content')
    <form class="ajax-form dash-content p-0" data-jsc="ajax-form" method="post"
          action="{{ route('core.brand.brand.store') }}" data-after-success="refresh">
        @csrf
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
        <input type="hidden" name="backurl" value="">
        <div class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
            <section class="parent min-h-fit">
                <div class="header p-0 card-info responsive-md">
                    <div class="item active">
                        <i class="icon si-anchor"></i>
                        <div class="text">
                            <span class="title">افزودن برند</span>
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
                                <input type="text" name="name_fa" placeholder="عنوان خوا را بنویسید...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>english title</label>
                                <input type="text" name="name_en" placeholder="Write your title...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>slug</label>
                                <input type="text" name="slug" placeholder="Write your slug...">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات برند </label>
                            <textarea class="editor" name="description"
                                      placeholder="توضیحات برند را وارد کنید">{{ old('description') ?? '' }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="text">
                                <label class="my-3 fw-700"> اطلاعات برند </label>
                            </div>

                            <div id="features-content" class="row">
                                {{-- append feature here --}}
                            </div>

                            <div class="row">
                                {{-- ///add featur button/// --}}
                                <div class="col-12 w-100 d-flex justify-content-end">
                                    <button id="add-feature" class="btn  bg-success mt-2">
                                        <i class="icon si-plus-r"></i>
                                    </button>
                                    @relativeInclude('partials._add_bran_template')
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row gy-2 gx-4">
                        <div class="col-12">
                            @relativeInclude('partials._add_contact_info')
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
                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative" for="file-file">
                                    <i class="si-folder-upload"></i>
                                    انتخاب فایل لوگوی برند
                                    <input type="file" name="logo" id="file-file" class="d-none">
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="simple p-0">
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        برند اصلی
                        <input type="hidden" class="switch me-2" name="" value="false">
                        <input type="checkbox" class="switch me-2" name="is_main" value="true">
                    </label>
                </section>

                <section class="simple p-0">
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        ترتیب قرارگیری
                        <input type="number" name="order">
                    </label>
                </section>

            </section>
        </div>
    </form>
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
    @include('Script::core.feature-add')
@endsection
