@extends('layouts.base-simple')
@section('title', 'تایید حساب کاربری')
@section('content')
    <div class="section-auth" id="app">
        <v-onboarding-page api-key="{{generateStorageJWTToken(auth()->id())}}">
        </v-onboarding-page>
    </div>
@endsection
@section('footer')
    @include("Script::vue-template")
@endsection
