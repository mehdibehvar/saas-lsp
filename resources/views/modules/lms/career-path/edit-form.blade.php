@extends('layouts.base')
@section('title', 'ویرایش مسیر شغلی')
@section('content')
    <div class="dash-content" id="app">
        <v-career-path-form
            action-form="update"
            :career-path-id='@json($careerPath->id)'
            :storage-api-key='@json($storageApiKey)'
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
