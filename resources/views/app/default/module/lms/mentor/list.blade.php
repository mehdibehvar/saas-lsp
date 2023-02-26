@extends('app.default.layout.base')
@section('title', 'منتورها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-5 col-10','input_class' => ''])
                <div class="col-2 ltr me-auto">
                    <a href="" data-jsc="modal#modal-add-mentor" class="btn-circle sm si-plus-square"></a>
                </div>
            </div>
            <div class="content">
                @foreach($mentors as $mentor)
                    @relativeInclude('partials._mentor-item')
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
        $('.select-js-level').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
