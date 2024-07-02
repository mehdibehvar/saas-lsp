@extends('layouts.base')
@section('title', 'افزودن تاپیک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('okb.topic.list') => 'تاپیک‌های پایگاه دانش', 'افزودن'])
    @endcomponent
@endsection
@section('content')
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">افزودن تاپیک</span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ safe_route('okb.topic.store') }}">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{ safe_route('okb.topic.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-9">
                        <div class="row mt-2 mb-3 align-items-center">

                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>نوع</label>
                                    <select name="super_type" id="super_type">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach ($customTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>دسته بندی</label>
                                    <select name="category" id="category">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title" value="">
                                    <label>عنوان تاپیک</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="mini-editor" name="content" rows="4" placeholder="متن تاپیک"></textarea>
                            </div>
                            <div class="col-12">
                                <select data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                                        class="related_to select2-standard" data-placeholder="مرتبط با">
                                </select>
                                <input type="hidden" name="entity_type" value="">
                                <input type="hidden" name="entity_id" value="">
                            </div>

                            <div class="col-md-5 col-12">
                                <label>
                                    <input class="switch" type="checkbox" name="is_public">
                                    <span>تاپیک خصوصی (درون سازمانی)</span>
                                </label>
                            </div>
                            <div class="col-md-4 col-6" id="app">
                                <v-uploader
                                    :simple-uploader="true"
                                    :has-preview="true"
                                    collection-name="media"
                                    unique-id="{{ $unique_id }}"
                                    thumb-class="full-width"
                                    uploader-text="پیوست/ پاسخ صوتی یا ویدیویی"
                                >
                                </v-uploader>
                                <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                            </div>
                            <div class="col-md-3 col-6 d-flex me-auto">
                                <button type="submit" class="btn-primary px-5 me-auto">ایجاد تاپیک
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
    @include('Script::ckeditor')
@endsection
