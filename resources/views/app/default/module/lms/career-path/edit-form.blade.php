@extends('app.default.layout.base')
@section('title', 'ویرایش مسیر شغلی')
@section('content')
    <div class="dash-content" id="app">
        <v-career-path-form
            action-form="update"
            :career-path-id='@json($careerPath->id)'
        ></v-career-path-form>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100'
        });
        $('.select-js-parent').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100'
        });
    </script>
    @include("AppScript::vitejs")

@endsection
