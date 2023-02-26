@extends('app.default.layout.base')
@section('title', 'آموزش سازمانی')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['آموزش سازمانی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ route('app.organization.add') }}">افزودن</a>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-7 col-sm-9 col-8 ltr filter-content">
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['me' => 1])) }}"
                       class="btn-circle m-0 sm si-user" title="تاپیک‌های ایجاد شده توسط من"></a>
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['status' => \App\Modules\Support\Enums\TopicStatus::RESOLVED->value])) }}"
                       class="btn-circle m-0 sm si-check-circle text-success" title="حل شده"></a>
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['status' => \App\Modules\Support\Enums\TopicStatus::CLOSED->value])) }}"
                       class="btn-circle m-0 sm si-folder text-danger" title="بسته شده"></a>
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['status' => \App\Modules\Support\Enums\TopicStatus::OWNER_REPLIED->value])) }}"
                       class="btn-circle m-0 sm si-timer text-warning" title="پاسخ سوال‌کننده"></a>
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['status' => \App\Modules\Support\Enums\TopicStatus::OTHERS_REPLIED->value])) }}"
                       class="btn-circle m-0 sm si-email text-primary" title="پاسخ داده‌شده"></a>
                    <a href="{{ route('app.organization.list', array_merge(request()->query(), ['status' => \App\Modules\Support\Enums\TopicStatus::OPENED->value])) }}"
                       class="btn-circle m-0 sm si-folder-open" title="باز شده"></a>
                </div>
            </div>
            <div class="content">
                @foreach($organizations as $organization)
                    @relativeInclude('partials._organization-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $organizations->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'فیلتر دوره',
            cls: 'select-js w-100'
        });
    </script>
@endsection
