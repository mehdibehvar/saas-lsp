@extends('app.default.layout.base')
@section('title', 'شرایط اختصاص واحد '.$gamificationUnit->name_fa)
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ isset($gamificationUnit) ? route('gamification.unit.update', $gamificationUnit->id) :route('gamification.unit.store') }}">
        <section data-jsc="tabs">
            @csrf
            <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">

            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-award-r"></i>
                    <div class="text">
                        <span class="title">شرایط اختصاص واحد {{ $gamificationUnit->name_fa }} به کاربران</span>
                    </div>
                </a>
                <a href="{{ route('gamification.unit.list') }}" class="btn btn-outline-secondary sm me-auto ms-3">بازگشت</a>
            </div>
            <div class="tab-content active">
                {{--TODO: add Assignment conditions form for units.--}}
            </div>
        </section>
    </form>
@endsection
