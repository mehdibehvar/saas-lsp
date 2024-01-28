@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
    <div class="dash-content p-stable">
        <div class="container">
            <section class="parent">
                <button onclick="startTimer()" class="btn bg-primary" data-disable-time="10">
                    برو به
                    <i class="timer-display">                       
                    </i>
                    <i class="icon si-copy-r"></i>
                </button>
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
@endsection
