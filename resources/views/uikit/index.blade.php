@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
    <div id="app" class="dash-content p-stable">
        <div class="container">
            <section class="parent">
                @relativeInclude('partials.vue-uploader')
                @relativeInclude('partials.vue-tab-content')
                @relativeInclude('partials.wizard')
                @relativeInclude('partials.card-table')
                @relativeInclude('partials.filter-box')
                @relativeInclude('partials.video-overlay')
                @relativeInclude('partials.toast')
                @relativeInclude('partials.inline-edit')
                @relativeInclude('partials.ajax-request')
                @relativeInclude('partials.collapse-box')
                @relativeInclude('partials.upload-progress')
                @relativeInclude('partials.tabs')
                @relativeInclude('partials.list-row-footer')
                @relativeInclude('partials.gallery')
                @relativeInclude('partials.select2')
                @relativeInclude('partials.disabletimer')
                @relativeInclude('partials.upload-gallery')
                @relativeInclude('partials.open-modal-btn')
                @relativeInclude('partials.social-icons')
            </section>
        </div>
        <v-confirmdialog></v-confirmdialog>
    </div>
@endsection

@section('footer')
    @include('Script::uikit-just-validate')
    @include("Script::vue-template")
@endsection
