@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
    <div class="dash-content p-stable">
        <div class="container">
            <section class="parent">

                <!-- Filter Box -->
                <section class="no-header">
                    <div class="content padding-x">
                        <form class="content row" enctype="multipart/form-data" method="post"
                              data-after-success="refresh" data-jsc="ajax-form"
                              action="http://7learn.localhost/hlms/section/1/edit">
                            <div class="col-12 mb-5">
                                <p class="ltr mb-2">Main CKEditor</p>
                                <textarea name="content" class="editor"></textarea>
                            </div>

                            <div class="col-12 mb-5">
                                <p class="ltr mb-2">Mini CKEditor</p>
                                <textarea name="content" class="mini-editor"></textarea>
                            </div>

                            <div class="col-12" id="app">
                                <p class="ltr mb-2">Load CKEditor using VUE</p>
                                <v-ckeditor></v-ckeditor>
                            </div>

                        </form>
                    </div>
                </section>

            </section>
        </div>
    </div>
@endsection

@section('footer')
    @include('Script::ckeditor')
    @include("Script::vue-template")
@endsection
