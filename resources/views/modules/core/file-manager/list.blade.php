@extends('layouts.base')
@section('title', 'فایل منیجر')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['فایل منیجر'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مدیا</span>
                    </div>
                </div>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content tab-content active">
                {{--                @relativeInclude('partials._filters')--}}
                @relativeInclude('partials._form-add-file')
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-3 ms-sm-4">
                                <div class="list-col flex-grow-1">
                                    <span class="title">پرونده</span>
                                </div>
                                <img class="lg">
                                <div class="list-col md">
                                    <span class="title">انتخاب محصول</span>
                                </div>
                                <div class="list-col align-items-center sm">
                                    <span class="title">حجم</span>
                                </div>
                                <div class="list-col align-items-end">
                                    <span class="title">اطلاعات</span>
                                </div>
                            </div>
                        </div>
                        @foreach($attachments as $attachment)
                            @relativeInclude('partials._file-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $attachments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
