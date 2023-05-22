@extends('layouts.base')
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
                @relativeInclude('partials._module-stats')
            </div>
            <div class="content tab-content mt-3 padding-x active">
                @foreach($modules as $module)
                    @relativeInclude('partials._module-item', ['module' => $module])
                @endforeach
            </div>
            <div class="content tab-content padding">
                @relativeInclude('partials._module-export')
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

