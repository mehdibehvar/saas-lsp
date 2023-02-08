@extends('app.default.layout.base')
@section('title', 'افزودن unit')
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($gamificationUnit) ? route('gamification.unit.update', $gamificationUnit->id) :route('gamification.unit.store') }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="{{ route('gamification.unit.list', ['tab' => 'main']) }}">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">اطلاعات پایه</span>
                    </div>
                </a>
                <a class="item" href="{{ route('gamification.unit.list', ['tab' => 'convert_conditions']) }}">
                    <i class="icon si-shuffle-r"></i>
                    <div class="text">
                        <span class="title">شرایط تبدیل</span>
                    </div>
                </a>
                <a class="item" href="{{ route('gamification.unit.list', ['tab' => 'transfer_conditions']) }}">
                    <i class="icon si-repeat-r"></i>
                    <div class="text">
                        <span class="title">شرایط انتقال</span>
                    </div>
                </a>
                <a class="item" href="{{ route('gamification.unit.list', ['tab' => 'access']) }}">
                    <i class="icon si-alert-octagon-r"></i>
                    <div class="text">
                        <span class="title">دسترسی</span>
                    </div>
                </a>
            </div>
            @relativeInclude('partials._basic-form')
            @relativeInclude('partials._convert-conditions-form')
            @relativeInclude('partials._transfer-conditions-form')
            @relativeInclude('partials._access-form')
        </section>
    </form>
@endsection
