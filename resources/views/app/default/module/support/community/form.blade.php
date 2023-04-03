@extends('app.default.layout.base')
@section('title', 'افزودن تاپیک')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('support.community.list') => 'موضوعات', 'افزودن'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">افزودن موضوع</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('AppScript::quill-editor-multiple')
    @include('AppScript::magic-suggest')
@endsection
