@extends('app.default.layout.base')
@section('title', 'واحدهای امتیازی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ route('gamification.unit.add') }}">افزودن</a>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-7 col-sm-9 col-8 ltr filter-content">
                    <a href="{{ route('gamification.unit.list', array_merge(request()->query(), ['type' => \App\Modules\Gamification\Enums\UnitType::COIN->value])) }}"
                       class="m-0 sm btn-circle {{ \App\Modules\Gamification\Enums\UnitType::COIN->toIcon() }} {{ \App\Modules\Gamification\Enums\UnitType::COIN->toClass() }}"
                       title="{{ \App\Modules\Gamification\Enums\UnitType::COIN->toPersian() }}"></a>
                    <a href="{{ route('gamification.unit.list', array_merge(request()->query(), ['type' => \App\Modules\Gamification\Enums\UnitType::POINT->value])) }}"
                       class="m-0 sm btn-circle {{ \App\Modules\Gamification\Enums\UnitType::POINT->toIcon() }} {{ \App\Modules\Gamification\Enums\UnitType::POINT->toClass() }}"
                       title="{{ \App\Modules\Gamification\Enums\UnitType::POINT->toPersian() }}"></a>
                </div>
            </div>
            <div class="content">
                @foreach($unites as $unit)
                    @relativeInclude('partials._unit-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $unites->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

