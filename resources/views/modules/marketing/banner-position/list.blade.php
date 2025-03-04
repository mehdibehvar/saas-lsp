@extends('layouts.base')
@section('title', 'جایگاه های بنری')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['جایگاه های بنری'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="#"
                   class="item">
                    <i class="icon si-image-3"></i>
                    <div class="text">
                        <span class="title">جایگاه های بنری</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @forelse($data['BannerPositionIndexData']->result as $promotionPosition)
                        @relativeInclude('partials._banner-position-item', compact('promotionPosition'))
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
