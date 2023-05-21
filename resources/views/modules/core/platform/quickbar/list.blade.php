@extends('layouts.base')
@section('title', 'لینک ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['لینک ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative search-js','input_class' => ''])
                <div class="col-lg-9 col-sm-11 col-10 me-auto">
                    <a onclick="toggleClass(this, '.list-row-simple.custom', 'collapsed')"
                       class="btn-success sm px-5 float-start">
                        <i class="si-plus-r"></i>
                        <span>افزودن لینک سفارشی</span>
                    </a>
                    <a onclick="toggleClass(this, '.list-row-simple.internal', 'collapsed')"
                       class="btn-success sm px-5 float-start ms-2">
                        <i class="si-plus-r"></i>
                        <span>افزودن لینک</span>
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="list-row-simple internal collapse">
                    @relativeInclude('partials._quickbar-link-form', ['quickbarLink' => null])
                </div>
                <div class="list-row-simple custom collapse">
                    @relativeInclude('partials._quickbar-custom-link-form', ['quickbarLink' => null])
                </div>
                <div class="padding-x mt-4">
                    @foreach($quickbarLinks as $quickbarLink)
                        @relativeInclude('partials._quickbar-link-item')
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
