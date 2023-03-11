@extends('app.default.layout.base')
@section('title', 'تیم‌ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('hr.team.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن تیم
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($teams as $team)
                    @relativeInclude('partials._team-item')
                @endforeach
                    <div class="row row-fix-m">
                        <div class="col-12 pt-4">
                            {{--@include('AppComponent::pagination')--}}
                        </div>
                    </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
@endsection
