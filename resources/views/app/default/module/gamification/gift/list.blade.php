@extends('app.default.layout.base')
@section('title', 'هدایا')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['هدایا'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="{{ route('gamification.gift.add') }}">افزودن</a>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-7 col-sm-9 col-8 ltr filter-content">
                    @foreach(\App\Modules\Gamification\Gift\Enums\GiftType::cases() as $case)
                        <a href="{{ route('gamification.gift.list', array_merge(request()->query(), ['type' => $case->value])) }}"
                           class="m-0 sm btn-circle {{ $case->toIcon() }}"
                           title="{{ $case->toPersian() }}"></a>
                    @endforeach
                    <span>|</span>
                    @foreach(\App\Modules\Gamification\Gift\Enums\GiftAccessMode::cases() as $case)
                        <a href="{{ route('gamification.gift.list', array_merge(request()->query(), ['type' => $case->value])) }}"
                           class="m-0 sm btn-circle {{ $case->toIcon() }}"
                           title="{{ $case->toPersian() }}"></a>
                    @endforeach
                </div>
            </div>
            <div class="content">
                @foreach($gifts as $gift)
                    @relativeInclude('partials._gift-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $gifts->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

