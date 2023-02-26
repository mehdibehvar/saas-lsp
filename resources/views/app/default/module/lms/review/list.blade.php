@extends('app.default.layout.base')
@section('title', 'ریویوها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-md-5 col-8','input_class' => ''])
                <div class="col-xl-2 col-md-3 col-4 me-auto">
                    <a href="#" data-jsc="modal#modal-add-review" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>ثبت
                        <span class="d-none d-sm-flex"> ریویوی جدید</span>
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($reviews as $review)
                    @relativeInclude('partials._review-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add')
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-courses').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
