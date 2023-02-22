@extends('app.default.layout.base')
@section('title', 'ویرایش '.($giftUnlockCondition->payload['description'] ?? 'شرایط'))
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [
                route('gamification.gift.list') => 'هدایا',
                route('gamification.giftUnlockCondition.list', $gift->id) => 'شرایط اختصاص هدیه '.$gift->title,
                'ویرایش '.($giftUnlockCondition->payload['description'] ?? 'شرایط')
     ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">ویرایش {{ ($giftUnlockCondition->payload['description'] ?? 'شرایط') }}</span>
                    </div>
                </a>
            </div>

            {{--Form section--}}
            <div class="tab-content active">
                <div class="row padding-x justify-content-center">
                    <div class="col-xl-12">
                        @relativeInclude('partials._unlock-condition-form')
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection

@section('footer')
    @include('AppScript::date-picker')
@endsection
