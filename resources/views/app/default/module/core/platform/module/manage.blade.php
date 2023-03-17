@extends('app.default.layout.base')
@section('title', 'مدیریت ماژول')
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-align-justify-2-r"></i>
                    <div class="text">
                        <span class="title">لیست ماژول‌ها</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">اکسپورت/ایمپورت ماژول</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding-y active">
                <div class="header row padding-x">
                    <form action="{{ route('platform.module.management') }}" method="get" class="row">
                        <div class="col-lg-2">
                            <select name="type">
                                <option value="">همه ({{ $platformCounts->sum() }} عدد)</option>
                                @foreach($platformTypes as $type)
                                    <option value="{{$type->value}}"
                                            @if(request()->get('type') == $type->value) selected="selected" @endif>{{ $type->toPersian() . " (" . ($platformCounts[$type->value] ?? 0) . " عدد)"}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-outline-danger sm" type="submit">صافی</button>
                    </form>

                </div>
                @relativeInclude('partials._module-list')
            </div>
            <div class="content tab-content padding">
                <div class="header row padding-x">
                    <form action="{{ route('platform.module.management') }}" method="get" class="row">
                        <div class="col-lg-2">
                            <select name="type">
                                <option value="">همه ({{ $platformCounts->sum() }} عدد)</option>
                                @foreach($platformTypes as $type)
                                    <option value="{{$type->value}}"
                                            @if(request()->get('type') == $type->value) selected="selected" @endif>{{ $type->toPersian() . " (" . ($platformCounts[$type->value] ?? 0) . " عدد)"}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-outline-danger sm" type="submit">صافی</button>
                    </form>

                </div>
                @relativeInclude('partials._module-data')
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-route-names').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            maxSelection: 1
        });
    </script>
@endsection
@section('modals')
    @include('AppComponent::action-modal')
@endsection

