@extends('app.default.layout.base')
@section('title', 'مدل‌های شایستگی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('hr.competency.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن مدل شایستگی
                    </a>
                </div>
            </div>
            <div class="content">
                @for($i=1;$i<=22;$i++)
                    @relativeInclude('partials._competency-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-course-header').magicSuggest({
            placeholder: 'دوره‌ها...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-subscription-header').magicSuggest({
            placeholder: 'نوع ثبت‌نام...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-certificate-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-certificate-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-index').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
