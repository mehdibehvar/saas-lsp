@extends('layouts.base')
@section('title', 'افزودن تاپیک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('okb.topic.list') => 'تاپیک‌های پایگاه دانش', 'افزودن'])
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

            <div class="row padding-x pt-lg-3 justify-content-center">
                <div class="col-xl-9">
                    @relativeInclude('partials._okb-form')
                </div>
            </div>

        </section>
    </div>
@endsection

@section('footer')
    @include('Script::ckeditor')
@endsection
