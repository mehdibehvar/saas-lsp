@extends('app.default.layout.base')
@section('title', 'شرایط اختصاص هدیه '.$gift->title)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('gamification.gift.list') => 'هدایا', 'شرایط اختصاص هدیه '.$gift->title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">شرایط اختصاص هدیه {{ $gift->title }} به کاربران</span>
                    </div>
                </a>
            </div>

            <div class="tab-content active">
                @if(! $gift->is_active)
                    <div class="bg-warning text-white py-2 px-4 list-row-simple mb-3">
                        <i class="si-alert-circle fs-20" style="vertical-align: middle"></i>
                        <span>توجه داشته باشید هدیه {{ $gift->title }} در حال حاضر غیرفعال می باشد.</span>
                    </div>
                @endif
                {{--Form section--}}
                <div class="row padding-x justify-content-center">
                    <div class="col-xl-12" id="giftUnlockConditionForm">
                        @relativeInclude('partials._unlock-condition-form')
                    </div>
                </div>

                {{--Lists--}}
                <div class="px-4 mt-4">
                    @foreach($unlockConditions as $unlockCondition)
                        @relativeInclude('partials._unlock-condition-item')
                    @endforeach
                    <div class="row row-fix-m">
                        <div class="col-12 pt-4">
                            {{ $unlockConditions->appends(request()->all())->links('AppComponent::pagination') }}
                        </div>
                    </div>
                </div>

            </div>

        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection

@section('footer')
    @include('AppScript::date-picker')
@endsection
