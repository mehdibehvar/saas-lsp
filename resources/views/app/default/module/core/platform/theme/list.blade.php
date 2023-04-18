@extends('app.default.layout.base')
@section('title', 'تم‌‌های سیستم')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['تم‌‌های سیستم'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-3','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-5 col-9 me-auto">
                    <a href="{{ route('platform.theme.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن تم
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($themes as $theme)
                    @relativeInclude('partials._theme-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('footer')
    <script>
/*        $(document).on('change', 'input[name=current_dark], input[name=current_light]', function () {

        })*/
    </script>
@endsection
@section('modals')
    @include('AppComponent::action-modal')
@endsection
