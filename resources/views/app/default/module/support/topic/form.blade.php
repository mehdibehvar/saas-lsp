@extends('app.default.layout.base')
@section('title', 'افزودن تاپیک')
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
            <form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh"
                  data-jsc="ajax-form"
                  action="{{ route('support.topic.store') }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ route('support.topic.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-6 col-12">
                                <div class="input">
                                    <input type="text" name="title" value="">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>موضوع</label>
                                    <select name="subject" id="subject">
                                        <option value="">انتخاب کنید ...</option>
                                        <option value="{{ \Modules\Support\Enums\Subject::QUESTION->value }}">{{ \Modules\Support\Enums\Subject::QUESTION->name }}</option>
                                        <option value="{{ \Modules\Support\Enums\Subject::TIP->value }}">{{ \Modules\Support\Enums\Subject::TIP->name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="input-group">
                                    <label>دسته بندی</label>
                                    <select name="category" id="category">
                                        <option value="">انتخاب کنید ...</option>
                                        <option value="1">test</option>
                                        <option value="2">test2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea name="content" rows="6"
                                          placeholder="متن تاپیک"></textarea>
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn-primary w-100">ایجاد تاپیک
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')

@endsection
