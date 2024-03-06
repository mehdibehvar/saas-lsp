@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
    <div class="dash-content p-stable">
        <div class="container">
            <section class="parent">
                <!-- Filter Box -->
                <section class="no-header">
                    <div class="content padding-x">
                   <div class="row">
                    <div class="col-12">
                        <div id="app">
                            <v-lottory>

                            </v-lottory>
                        </div>
                    </div>
                   </div>
                    </div>
                </section>

            </section>
        </div>
    </div>
@endsection

@section('footer')
    @include('Script::vue-template')
@endsection
