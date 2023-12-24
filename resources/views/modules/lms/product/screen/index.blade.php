@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('me.enrollment.list') => 'دوره‌های من','دوره'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable section-enrollment-screen position-relative">
        @if(isset($startItemTransformer['chapter']))
            <section class="gap-0" data-jsc="tabs">
                <div class="header p-0 card-info" id="header">
                    <div class="item tab active">
                        <span class="title">ویدیو</span>
                    </div>
                    @if($startItemTransformer['product']->support_type != 'no-support')
                        <div class="item tab">
                            <span class="title">سوالات</span>
                        </div>
                    @endif
                    <div class="item tab ms-auto">
                        <span class="title">نظرات</span>
                    </div>
                    <div class="tab p-0 ps-2 d-flex d-xl-none">
                        <button class="btn-circle sm si-menu-r"
                                onclick="toggleClass(this, '.section-chapters', 'show')"></button>
                    </div>
                </div>
                @relativeInclude('partials.tab-video.index')
                @if($startItemTransformer['product']->support_type != 'no-support')
                    @relativeInclude('partials.tab-topic.index')
                @endif
                @relativeInclude('partials.tab-review.index')
            </section>
            @relativeInclude('partials.sidebar.index')
        @elseif(count($startItemTransformer['chapters']) > 0)
            <section>
                <div class="screen-alert">
                    <i class="si-alert-circle-r icon"></i>
                    <p class="text">{{ 'برای دوره '.$startItemTransformer['enrollment']->entity->title.' محتوا یافت نشد' }}</p>
                </div>
            </section>
            @relativeInclude('partials.sidebar.index')
        @else
            <section>
                <div class="screen-alert">
                    <i class="si-alert-circle-r icon"></i>
                    <p class="text">{{ 'برای دوره '.$startItemTransformer['enrollment']->entity->title.' محتوا یافت نشد' }}</p>
                </div>
            </section>
        @endif
    </div>
@endsection
@section('footer')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/lms-product-screen.js') }}"></script>
    @include('Script::ckeditor')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let elements = [
                // Video Js
                '.vjs-big-play-button.vjs-big-play-button',
                // Kavimo
                '.kavimo_vis_embed.kavimo_vis_big_playbutton'
            ];
            let enrollmentId = {{Js::from($startItemTransformer['enrollment']['id'])}};
            let productItemId = {{Js::from($startItemTransformer['enrollment']['entity_id'])}};

            function sendRequest() {
                axios.put(`/api/v1/lms/enrollment/${enrollmentId}/signal/${productItemId}`,{
                    signal: 'played',
                }).then(res=>{
                },data=>{
                    console.log('Server response:', data);
                })
            }

            function addClickEventToPlayerElements() {
                elements.forEach(element => {
                    const selectedElement = document.querySelector(element);
                    if (selectedElement) {
                        selectedElement.addEventListener('click', sendRequest);
                    }
                });
            }

            addClickEventToPlayerElements();
        });

    </script>
@endsection
