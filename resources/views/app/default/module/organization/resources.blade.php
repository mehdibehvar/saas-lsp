@extends('app.default.layout.base')
@section('title', 'منابع سازمان '.$organization->name_fa)
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('app.organization.list') => 'آموزش سازمانی', 'منابع سازمان'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-md-2 col-4 title">
                    <span>{{ $organization->name_fa }}</span>
                </div>
                <div class="col-lg-2 col-md-3 col-4">
                    <form action="" id="filter-type">
                        <select name="type" id="" class="type">
                            <option value="">انتخاب نوع منبع</option>
                            @foreach($types as $type)
                                @php($typeName = \App\Modules\Organization\Entities\OrganizationResource::typeName($type))
                                <option {{ $typeName == request('type') ? 'selected' : '' }} value="{{ $typeName }}">{{ \App\Modules\Organization\Entities\OrganizationResource::typeToPersian($type) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-md-4 col-4 me-auto position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($resources as $resource)
                    @relativeInclude('partials._resource-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $resources->appends(request()->all())->links('AppComponent::pagination') }}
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
    <script>
        $(document).on('change', 'select.type', function (e, m) {
            $('#filter-type').submit();
        });
    </script>
@endsection
