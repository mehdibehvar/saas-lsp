@extends('layouts.base')
@section('title', 'مسیر شغلی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['مسیر شغلی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ safe_route('lms.career-path.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن <span class="d-none d-sm-inline-flex">مسیر شغلی</span>
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($careerPaths as $careerPath)
                    @relativeInclude('partials._career-path-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
