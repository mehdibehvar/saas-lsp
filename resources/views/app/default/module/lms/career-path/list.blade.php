@extends('app.default.layout.base')
@section('title', 'مسیر شغلی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('lms.career-path.add') }}" class="btn-success sm w-100 float-start">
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
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-header').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
