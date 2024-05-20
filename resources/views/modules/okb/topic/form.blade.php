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
            <form class="content" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ safe_route('okb.topic.store') }}">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{ safe_route('okb.topic.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-6 col-12">
                                <div class="input">
                                    <input type="text" name="title" value="">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>نوع</label>
                                    <select name="super_type" id="super_type">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach($customTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="mini-editor" name="content" rows="4" placeholder="متن تاپیک"></textarea>
                            </div>
                            <div class="col-12">
                                <label>
                                    <input class="switch" type="checkbox" name="is_public">
                                    <span>قابل نمایش / غیرقابل نمایش</span>
                                </label>
                            </div>
                            <div class="col-lg-6 col-6" id="app">
                                <v-uploader
                                    :simple-uploader="true"
                                    :has-preview="true"
                                    collection-name="document"
                                    unique-id="{{ $unique_id }}"
                                >
                                </v-uploader>

                                {{--                                <label class="btn w-100 full position-relative" for="attachment">--}}
{{--                                    <i class="si-paperclip-r"></i> پیوست--}}
{{--                                    <input type="file" name="attachment" id="attachment" class="d-none">--}}
{{--                                </label>--}}
                            </div>
                            <div class="col-lg-3 col-4 d-flex me-auto">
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
