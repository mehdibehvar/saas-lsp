@extends('layouts.base')
@section('title', 'کوتاه کننده لینک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کوتاه کننده لینک'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section class="parent">

            <section class="padding">
                <div class="wizard tabs content-transparent">
                    <div class="header row">
                        @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                    </div>
                    <div class="list-row-simple collapse collapsed pb-3 mb-5">
                        @relativeInclude('partials._link-form', ['shortLink' => null, 'btnName' => 'ایجاد'])
                    </div>
                </div>
            </section>

            <section class="padding">
                <div class="wizard tabs content-transparent">
                    <div class="content">
                        <div class="padding-x card-info d-none d-md-flex">
                            <a href="{{ safe_route('core.shortlink.list',['tab' => 'manually']) }}"  class="item {{ (request('tab')=='manually')?'active':'' }}">
                                <span class="title fw-700"> دستی</span>
                            </a>
                            <a href="{{ safe_route('core.shortlink.list',['tab' => 'automatic']) }}"  class="item {{ (request('tab')=='automatic')?'active':'' }}">
                                <span class="title fw-700">خودکار</span>
                            </a>
                            {{--                <a href="{{ safe_route('core.shortlink.list',['tab' => 'active']) }}"  class="item {{ (request('tab')=='active')?'active':'' }}">--}}
                            {{--                    <span class="title fw-700">فعال</span>--}}
                            {{--                </a>--}}
                            {{--                <a href="{{ safe_route('core.shortlink.list',['tab' => 'best']) }}"  class="item {{ (request('tab')=='best')?'active':'' }}">--}}
                            {{--                    <span class="title fw-700">برترین ها</span>--}}
                            {{--                </a>--}}
                        </div>

                        <div class="padding-x">
                            @forelse($shortLinks as $shortLink)
                                @relativeInclude('partials._link-item')
                            @empty
                                آیتمی یافت نشد!
                            @endforelse
                        </div>
                        <div class="row row-fix-m">
                            <div class="col-12 pt-4">
                                {{ $shortLinks->appends(request()->all())->links('Component::pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

@relativeInclude('partials._list-scripts')
