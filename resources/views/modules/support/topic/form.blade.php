@extends('layouts.base')
@section('title', 'افزودن تاپیک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('support.topic.list') => 'تاپیک های پشتیبانی', 'افزودن تاپیک'])
    @endcomponent
@endsection
@section('content')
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
                action="{{ safe_route('support.topic.store') }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ safe_route('support.topic.list') }}">
                @php($uniqueId = create_unique_id())
                <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title" value="">
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>محل انتشار</label>
                                    <select name="section" id="section">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach (\App\Modules\Support\Enums\TopicSection::cases() as $case)
                                            <option value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>جامعه تاپیک</label>
                                    <select name="community" id="community" class="select2">
                                        <option></option>
                                        @foreach ($communities as $id => $slug)
                                            <option value="{{ $id }}">{{ $slug }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>دپارتمان</label>
                                    <select name="department" id="department">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach ($departments as $id => $name_fa)
                                            <option value="{{ $id }}">{{ $name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="mini-editor" name="content" rows="3"
                                          data-unique_id="{{ $uniqueId }}" placeholder="متن تاپیک"></textarea>
                            </div>
                            <div class=" col-md-4 col-4" id="app">
                                <v-uploader
                                    :simple-uploader="true"
                                    unique-id="{{ $uniqueId }}"
                                    collection-name="support"
                                    uploader-text="پیوست">
                                </v-uploader>
                            </div>
                            <div class="col-4 col-4 me-auto d-flex">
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
