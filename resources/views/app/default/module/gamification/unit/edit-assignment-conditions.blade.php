@extends('app.default.layout.base')
@section('title', 'ویرایش '.($unitAssignmentCondition->payload['description'] ?? 'شرایط'))
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [
                route('gamification.unit.list') => 'واحدهای امتیازی',
                route('gamification.unitAssignmentCondition.list', $unit->id) => 'شرایط اختصاص واحد '.$unit->name_fa,
                'ویرایش '.($unitAssignmentCondition->payload['description'] ?? 'شرایط')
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
                        <span class="title">ویرایش {{ ($unitAssignmentCondition->payload['description'] ?? 'شرایط') }}</span>
                    </div>
                </a>
            </div>

            {{--Form section--}}
            <div class="tab-content active">
                <div class="row padding-x justify-content-center">
                    <div class="col-xl-12">
                        @relativeInclude('partials._assignment-condition-form')
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
