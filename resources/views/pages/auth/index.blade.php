@extends('layouts.base-simple')
@section('title', 'ورود به سایت')
@section('content')
    <div class="section-auth" id="app">
            <v-auth-page client-url={{client_url()}}>
            </v-auth-page>
    </div>
@endsection
@section('footer')
    @include("Script::vue-template")
@endsection
