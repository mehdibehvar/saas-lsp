@extends('layouts.base')
@section('title', 'افزودن کاندیدا')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.candidate.list')=>'کاندیداها','افزودن کاندیدا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content" id="app">
        @php
        $unique_id = create_unique_id();
    @endphp
    <v-candidate-form 
    action-form="create"
    :unique-id="'{{ $unique_id }}'"
    :candidate-type='@json($candidateType)'>
    </v-candidate-form>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include("Script::vue-template")
    @include("Script::ziggy")
@endsection
