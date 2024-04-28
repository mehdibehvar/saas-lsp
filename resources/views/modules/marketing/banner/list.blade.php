@extends('layouts.base')
@section('title', 'لیست قلاب ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <a href="{{ safe_route('marketing.banner.add') }}" class="btn btn-success sm">
                    <i class="si-plus-r"></i>
                    افزودن بنر
                </a>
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

