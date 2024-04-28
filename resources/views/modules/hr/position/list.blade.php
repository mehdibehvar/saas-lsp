@extends('layouts.base')
@section('title', 'عناوین شغلی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['عناوین شغلی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ safe_route('hr.position.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن پوزیشن‌ شغلی
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($positions as $position)
                    @relativeInclude('partials._position-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{--@include('Component::pagination')--}}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
  <script src="{{ Vite::asset('resources/assets/js/charts/radar-chart.js')}}" type="module"></script>

@endsection
