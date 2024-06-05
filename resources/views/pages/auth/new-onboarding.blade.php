@extends('layouts.base-simple')
@section('title', 'تایید حساب کاربری')
@section('content')
    <div class="section-auth" id="app">
        <v-onboarding-page :mobile-verified="true" :email-verified="true">
        </v-onboarding-page>
    </div>
@endsection
@section('footer')
    @include("Script::vue-template")
@endsection
