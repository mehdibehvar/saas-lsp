@extends('app.default.layout.base')
@section('title', 'سوالات پرسونا')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('core.persona.list') }}" class="item">
                    <i class="icon si-file-text"></i>
                    <div class="text">
                        <span class="title">پرسونا</span>
                    </div>
                </a>
                <a href="{{ route('core.question.list') }}" class="item active">
                    <i class="icon si-question"></i>
                    <div class="text">
                        <span class="title">سوالات پرسونا</span>
                    </div>
                </a>
                @include('AppComponent::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m align-items-center">
                    <div class="col-xl-2 col-md-3 col-sm-4 col-6">
                        <a href="{{ route('core.question.add') }}" class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-xl-8 col-md-6 col-sm-4 col-3"></div>
                    <div class="col-xl-2 col-md-3 col-sm-4 col-3 position-relative">
                        <div class="position-absolute" style="left: 20px;top: -12px;">
                            <span class="fs-13">تعداد: </span>
                            <span class="fs-13 text-success">{{ $questions->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="list-row head">
                    <div class="content">
                        <div class="scrollable">
                            <div class="separator si-edit-3-r op-0"></div>
                            <div class="list-col w-max-content">
                                <span class="subtitle">عنوان سوال</span>
                            </div>
                        </div>
                        <span class="subtitle d-none d-sm-inline-flex">میزان اهمیت</span>
                        <a href="" class="row-icon btn-circle sm op-0"></a>
                        <a href="" class="row-icon btn-circle sm op-0"></a>
                    </div>
                </div>
                @foreach($questions as $question)
                    @relativeInclude('partials._user-question-item')
                @endforeach
                <div class="px-4 mt-3">
                    {{ $questions->appends(request()->all())->links('AppComponent::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials.modal-delete')
@endsection
