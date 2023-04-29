@extends('layouts.base')
@section('title', 'افزودن مسیر شغلی')
@section('content')
    <div class="dash-content" id="app">
        <v-career-path-form
                action-form="create"
        ></v-career-path-form>
    </div>
@endsection
@section('footer')
    @include('Script::magic-suggest')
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
    @include("Script::vitejs")
@endsection
