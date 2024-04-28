@extends('layouts.base')
@section('title', 'ویرایش نمرات '.$survey->title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['ویرایش نمرات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">{{ 'ویرایش نمرات '.$survey->title }}</span>
                    </div>
                </div>
            </div>
            <form class="content" novalidate
                  data-jsc="ajax-form" data-after-success="replace"
                  method="post" action="{{safe_route('survey.scoring.update',$survey->id)}}">
                @csrf
                @forelse($survey->itemsByScore()->get() as $item)
                    @relativeInclude('partials._quiz-item',$item)
                @empty
                @endforelse
                <div class="list-row">
                    <div class="content">
                        <span class="title md text-primary me-auto">ثبت نمره برای تمامی سوالات</span>
                        <div class="list-col ms">
                            <div class="input-group primary bg-white">
                                <span class="max-w-fit badge-primary-light">0</span>
                                <input id="change-all" type="range" min="0" max="10" value="0">
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn-primary ms-4 me-auto px-5" type="submit">ذخیره</button>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::tooltip')
    <script type="module">
        $(function () {
            $('.item-score').change(function () {
                let score = $(this).val();
                $(this).parent().find('span:first').text(score);
            });

            $('#change-all').change(function () {
                let itemScore = $('.item-score');
                let score = $(this).val();
                $(this).parent().find('span:first').text(score);
                itemScore.val(score);
                itemScore.each(function () {
                    $(this).parent().find('span:first').text(score);
                });
            });
        })
    </script>
@endsection
