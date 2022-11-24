@extends('app.default.layout.base')
@section('title', 'جلسات (رویدادها)')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-lg-3 col-sm-5 col-10','input_class' => ''])
                <div class="col-2 ltr me-auto">
                    <a href="" class="btn-circle sm si-plus-square"></a>
                </div>
            </div>
            <div class="content">
                @for($i=1;$i<=5;$i++)
                    @include('app.default.module.core.events.partials._event-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modal')
    @include('app.default.module.core.events.partials._modal-add-event')
@endsection
