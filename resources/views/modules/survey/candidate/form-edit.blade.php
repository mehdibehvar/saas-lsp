@extends('layouts.base')
@section('title', 'ویرایش کاندیدا')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.candidate.list') => 'کاندیداها', 'ویرایش کاندیدا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <v-candidate-form action-form="update" :candidate='@json($candidate)'
            :candidate-type='@json($candidateType)'
            :selected-entity='@json($selectedEntity)'></v-candidate-form>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::ziggy')
@endsection
