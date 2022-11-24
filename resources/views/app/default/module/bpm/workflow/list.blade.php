@extends('app.default.layout.base')
@section('title', 'فرایند‌ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-4">
                    <a href="{{ route('bpm-workflow-add') }}" class="btn-success sm w-100">
                        <i class="si-plus-r icon"></i>
                        افزودن
                        <span class="d-none d-sm-inline position-relative end-neg-4">فرآیند جدید</span>
                    </a>
                </div>
                @include('app.default.components.general.search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-2','input_class' => ''])
            </div>
            <div class="content">
                @for($i=1;$i<=4;$i++)
                    @include('app.default.module.bpm.workflow.partials._workflow-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
