@extends('app.default.layout.base')
@section('title', 'لیست پرسشنامه')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])

                <div class="col-10 d-flex d-sm-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('survey.add',['type'=> 'simple_form']) }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        فرم ساده
                    </a>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 d-none d-sm-inline filter-content">
                    <a href="{{ route('survey.add',['type'=> 'quiz']) }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
آزمون
                    </a>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 d-none d-sm-inline filter-content">
                    <a href="{{ route('survey.add',['type'=> 'smart_form']) }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        فرم هوشمند
                    </a>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select class="select-js-header"></select>
                </div>
            </div>
            <div class="content">
                @forelse($surveys as $survey)
                    @relativeInclude('partials._survey-item',['survey'=> $survey])
                @empty
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $surveys->appends(request()->all())->links('AppComponent::pagination') }}
                </div>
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
