@extends('layouts.base')
@section('title', 'بنرها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="d-flex align-items-center justify-content-between gap-x-2">
                    <a href="#"
                       class="item">
                        <i class="icon si-image-3"></i>
                        <div class="text">
                            <span class="title">بنرها</span>
                        </div>
                    </a>
                    <i class="separator"></i>
                    <a class="btn-success sm"
                       href="{{route('marketing.promotion-position.banner.list',['promotionPosition'=>$promotionPosition->id,'is_active'=>1])}}">بنرهای
                        فعال</a>
                    <i class="separator"></i>
                    <a class="btn-warning sm"
                       href="{{route('marketing.promotion-position.banner.list',['promotionPosition'=>$promotionPosition->id,'is_active'=>0])}}">بنرهای
                        قبلی</a>
                    <i class="separator"></i>
                    <a class="btn-info md" href="#"><i class="icon si-eye-r"></i></a>
                </div>


                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-1 col-sm-1 col-1 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن</a>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @forelse($bannerContents as $bannerContent)
                        @relativeInclude('partials._banner-content-item', compact('bannerContent'))
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createTerm">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._banner-content-form', ['bannerContent' => null])
            </div>
        </div>
    </div>
@endsection
