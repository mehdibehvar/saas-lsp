@extends('layouts.base')
@section('title', 'ویرایش مسیر شغلی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.career-path.list')=>'مسیر شغلی','ویرایش مسیر شغلی'])
    @endcomponent
@endsection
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
    @include('Script::init-ckeditor')
    @include("Script::vue-template")
@endsection
