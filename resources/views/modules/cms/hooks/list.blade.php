@extends('layouts.base')
@section('title', 'مقالات')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-2 card-info">
                <a href="{{ route('cms.hook.add') }}" class="btn btn-success">
                    <i class="si-plus-r"></i>
                    افزودن قلاب
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <!--مقالات-->
            <div class="content tab-content active">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-4">
                                <div class="list-col flex-grow-1">
                                    <span class="title">عنوان</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">دسته‌بندی</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">وضعیت</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">تاریخ ایجاد</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">تاریخ بروزرسانی</span>
                                </div>
                            </div>
                        </div>
                        @foreach($hooks as $hook)
                            @relativeInclude('partials._hook-item', ['hook' => $hook])
                        @endforeach
                    </div>
                </div>
                {{--                <div class="row row-fix-m">--}}
                {{--                    <div class="col-12 pt-4">--}}
                {{--                        {{ $hooks->appends(request()->all())->links('Component::pagination') }}--}}
                {{--                    </div>--}}
                {{--                </div>--}}
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
