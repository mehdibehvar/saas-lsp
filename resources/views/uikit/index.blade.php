@extends('layouts.base')
@section('title', 'JS Kit')
@section('content')
<div class="dash-content p-stable">
    <div class="container">
        <section class="parent">
            @relativeInclude('partials.sortable')
            @relativeInclude('partials.vue-uploader')
            @relativeInclude('partials.vue-tab-content')
            @relativeInclude('partials.wizard')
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
            @relativeInclude('partials.disabletimer')
            @relativeInclude('partials.upload-gallery')
            @relativeInclude('partials.open-modal-btn')
            @relativeInclude('partials.social-icons')
        </section>
    </div>
    <v-confirmdialog></v-confirmdialog>
</div>
@endsection
<!-- <script >

    document.addEventListener('DOMContentLoaded', function() {
        const handleBackgroundUpload1 = () => {
            $(window).on('uploaded', function(event) {
                console.log(event.detail.media.url);

                const targetElement = $('.uploder-target1');
                console.log(targetElement);

                targetElement.attr('src', event.detail.media.url);

            });
            // window.addEventListener('uploaded', function(event) {
            //     console.log(event.detail);
            // });
        };
        const handleBackgroundUpload2 = () => {
            $(window).on('uploaded', function(event) {
                console.log(event.detail.media.url);

                const targetElement = $('.uploder-target2');
                console.log(targetElement);

                targetElement.attr('src', event.detail.media.url);

            });
            // window.addEventListener('uploaded', function(event) {
            //     console.log(event.detail);
            // });
        };
        handleBackgroundUpload1();
        handleBackgroundUpload2();
    });
</script> -->
@section('footer')
@endsection