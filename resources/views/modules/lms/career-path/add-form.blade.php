@extends('layouts.base')
@section('title', 'افزودن مسیر شغلی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.career-path.list')=>'مسیر شغلی','افزودن مسیر شغلی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        <v-career-path-form
                action-form="create"
        ></v-career-path-form>
    </div>
@endsection
@section('footer')
    @include('Script::init-ckeditor')
    @include("Script::vue-template")
@endsection
