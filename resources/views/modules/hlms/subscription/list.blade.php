@extends('layouts.base')
@section('title', 'دانش پذیران')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['دانش پذیران'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-3 col-4">
                    <form action="{{ safe_route('hlms.subscription.list') }}" class="row" data-jsc="submit-onChange">
                        <select name="course" id="course" class="sm" style="min-width: 120px">
                            <option value="">فیلتر دوره ها</option>
                            @foreach($courses as $id => $name)
                                <option value="{{ $id }}"
                                    {{ request('course') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-3 col-sm-2 col-2 me-auto text-start">
                    <a class="btn-circle sm si-import-2"
                       href="{{ safe_route('lms.enrollment.import', ['type' => \App\Modules\LMS\Enrollment\Enums\EnrollmentType::HlmsCourse->value, 'menu' => 'hlms']) }}"
                       data-tooltip="ایمپورت دسته جمعی دانش پذیران">
                    </a>
                    <div class="btn-primary sm" onclick="toggleClass(this, '.list-row-simple', 'collapsed')">
                        <i class="si-plus-r"></i>
                        <span>افزودن دانش پذیر</span>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="list-row-simple collapse">
                    @relativeInclude('partials._subscription-form', ['course' => null])
                </div>
                @foreach($subscriptions as $subscription)
                    @relativeInclude('partials._subscription-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $subscriptions->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    @include('Script::date-picker')
@endsection
