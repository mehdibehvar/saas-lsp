@extends('app.default.layout.base')
@section('title', 'لیست پاسخنامه')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content me-auto">
                    <select class="select-js-form"></select>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select class="select-js-user"></select>
                </div>
            </div>
            <div class="content">
                @forelse($answersheets as $answersheet)
                    @relativeInclude('partials._answers-item',['answersheet'=> $answersheet])
                @empty
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $answersheets->appends(request()->all())->links('AppComponent::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-form').magicSuggest({
            placeholder: 'جستجوی فرم ...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-user').magicSuggest({
            placeholder: 'جستجوی کاربر ...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
