@extends('layouts.base')
@section('title', 'دانشجویان')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-3','input_class' => ''])
                <div class="col-9 d-flex d-lg-none me-auto ltr">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-sm-6 d-none d-lg-flex filter-content">
                    <div class="input sm">
                        <input type="text" name="min_progress">
                        <label>حداقل پیشرفت</label>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-6 d-none d-lg-flex filter-content">
                    <select name="product" id="" class="select-js-course-header">
                        @foreach($onSaleProducts as $product)
                            <option value="{{ $product->id }}">{{ $product->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-2 col-6 d-none d-lg-flex filter-content">
                    {{--                    <select name="type" id="" class="select-js-subscription-header">--}}
                    {{--                        @foreach($enrollmentTypes as $key => $type)--}}
                    {{--                            <option value="{{ $key }}">{{ $type }}</option>--}}
                    {{--                        @endforeach--}}
                    {{--                    </select>--}}
                </div>
                <div class="col-xl-3 col-lg-12 col-sm-6 ltr d-none d-lg-flex filter-content">
                    {{--                    <a href="" data-jsc="modal#modal-chapter-enrollment" class="btn-circle sm si-plus-square"></a>--}}
                    {{--                    <a href="" data-jsc="modal#modal-active-gift" class="btn-circle sm si-emotion-sad"></a>--}}
                    <a href="" data-jsc="modal#modal-certification" class="btn-circle sm si-verified"></a>
                    <a href="" data-jsc="modal#modal-free-enrollment" class="btn-circle sm si-plus-square"></a>
                    <a href="" data-jsc="modal#modal-active-gift" class="btn-circle sm si-user-plus"></a>
                    <button class="btn-circle sm si-filter-2 filter-btn d-inline-flex d-none"></button>
                </div>
            </div>
            <div class="content">
                @foreach($enrollments as $enrollment)
                    @relativeInclude('partials._enrollment-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-active-gift')
    @relativeInclude('partials._modal-certificate')
    {{--    @relativeInclude('partials._modal-add-header-registration')--}}
    @relativeInclude('partials._modal-refund-link')
    @relativeInclude('partials._modal-add-free-registration')
@endsection
@section('footer')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-certificate-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            maxSelection: 1,
        });

        $('.select-js-course-header').magicSuggest({
            placeholder: 'دوره‌ها...',
            cls: 'select-js w-100 sm'
        });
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
