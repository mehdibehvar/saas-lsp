@extends('layouts.base')
@section('title', 'بنرها')
@section('breadcrumb')
{{--    @component('Component::breadcrumbs')--}}
{{--        @slot('items', [route('marketing.banner-position.list')=>'جایگاه های پروموشن','مدیریت بنرها'])--}}
{{--    @endcomponent--}}
@endsection
@section('content')
    {{dd($data)}}
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
{{--                @if(isset($bannerStatusUrls))--}}
{{--                    <div class="d-flex align-items-center justify-content-between gap-x-2">--}}
{{--                        <a href="{{$bannerStatusUrls->get('active')}}"--}}
{{--                           class="item">--}}
{{--                            <i class="icon si-image-check"></i>--}}
{{--                            <div class="text">--}}
{{--                            <span class="title">بنرهای--}}
{{--                        فعال</span>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                        <a href="{{$bannerStatusUrls->get('inactive')}}"--}}
{{--                           class="item">--}}
{{--                            <i class="icon si-image-cross"></i>--}}
{{--                            <div class="text">--}}
{{--                            <span class="title">بنرهای--}}
{{--                        غیرفعال</span>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                        <a href="{{$bannerStatusUrls->get('all')}}"--}}
{{--                           class="item">--}}
{{--                            <i class="icon si-play-circle"></i>--}}
{{--                            <div class="text">--}}
{{--                                <span class="title">مشاهده</span>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                @endif--}}

                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-2 col-sm-2 col-2 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن بنر جدید</a>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @forelse($data['banner_position_slides']->result->items() as $bannerPositionSlide)
                        @relativeInclude('partials._banner-position-slides-item', compact('bannerPositionSlide'))
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
{{--@section('modals')--}}
{{--    @include('Component::action-modal')--}}
{{--    <div class="modal stable lg" id="createTerm">--}}
{{--        <div class="card">--}}
{{--            <div class="header">--}}
{{--                <i class="icon si-plus-square"></i>--}}
{{--                <span>افزودن</span>--}}
{{--                <i class="close si-cross-r"></i>--}}
{{--            </div>--}}
{{--            <div class="content">--}}
{{--                @relativeInclude('partials._banner-position-slides-form', [--}}
{{--                        'bannerPositionSlide' => null,--}}
{{--                        'bannerPosition' =>$bannerPosition ?? null,--}}
{{--                        'backUrl'  => isset($bannerStatusUrls) ? $bannerStatusUrls->get('all') : null,--}}
{{--                      ])--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@endsection--}}
{{--@section('footer')--}}
{{--    @include('Script::date-picker')--}}
{{--@endsection--}}
