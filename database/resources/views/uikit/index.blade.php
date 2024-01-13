@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
    <div class="dash-content p-stable">
        <div class="container">
            <section class="parent">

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

            </section>
        </div>
    </div>
@endsection

@section('footer')
    @include('Script::uikit-just-validate')
    @include('Script::uikit-select2')
@endsection
