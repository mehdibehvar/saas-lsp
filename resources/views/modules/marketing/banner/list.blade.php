@extends('layouts.base')
@section('title', 'لیست قلاب ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <a href="{{ route('marketing.banner.add') }}" class="btn btn-success sm">
                    <i class="si-plus-r"></i>
                    افزودن بنر
                </a>
                <div class="col-lg-2 col-sm-6 me-auto">
                    @include('Component::search-box', ['parent_class' => 'col-12','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($banners as $banner)
                    @relativeInclude('partials._banner-item', ['banner' => $banner])
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

