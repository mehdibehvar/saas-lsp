@extends('layouts.base')
@section('title', 'سفارش ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['سفارش ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('shop.order.list', ['csi'=> ['start','middle'],'pids'=>request('pids')]) }}"
                   class="item {{is_array(request('csi')) && !array_diff(request('csi',['start','middle']),['start','middle']) ? 'active':''}}">
                    <div class="text">
                        <span class="title">سفارشات فعال <span><span
                                    style="display:{{is_array(request('csi')) && !array_diff(request('csi',['start','middle']),['start','middle']) ? 'block':'none'}}">({{$orders->total()}})</span></span></span>
                    </div>
                </a>
                <a href="{{ safe_route('shop.order.list', ['csi'=> 'success','pids'=>request('pids')]) }}"
                   class="item {{request('csi') == 'success' ? 'active':''}}">
                    <div class="text">
                        <span class="title">موفق <span style="display:{{request('csi') == 'success' ? 'block':'none'}}">({{$orders->total()}})</span></span>
                    </div>
                </a>
                <a href="{{ safe_route('shop.order.list', ['csi'=> 'failed','pids'=>request('pids')]) }}"
                   class="item {{request('csi') == 'failed' ? 'active':''}}">
                    <div class="text">
                        <span class="title">ناموفق <span
                                style="display:{{request('csi') == 'failed' ? 'block':'none'}}">({{$orders->total()}})</span></span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @foreach($orders as $order)
                        @relativeInclude('partials._order-item')
                    @endforeach
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $orders->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
