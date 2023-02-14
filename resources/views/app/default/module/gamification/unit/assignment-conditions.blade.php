@extends('app.default.layout.base')
@section('title', 'شرایط اختصاص واحد '.$unit->name_fa)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('gamification.unit.list') => 'واحدهای امتیازی', 'شرایط اختصاص واحد '.$unit->name_fa])
    @endcomponent
@endsection
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ route('gamification.unitAssignmentCondition.list', $unit->id) }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">شرایط اختصاص واحد {{ $unit->name_fa }} به کاربران</span>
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

            {{--Lists--}}
            <div class="content padding-x">
                @foreach($assignmentConditions as $assignmentCondition)
                    @relativeInclude('partials._assignment-condition-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $assignmentConditions->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>

        </section>
    </form>
@endsection
