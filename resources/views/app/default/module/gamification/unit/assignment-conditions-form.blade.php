@extends('app.default.layout.base')
@section('title', 'شرایط اختصاص واحد '.$gamificationUnit->name_fa)
@section('content')
    <form class="dash-content" enctype="multipart/form-data" method="post"
          data-after-success="refresh" data-jsc="ajax-form"
          action="{{ route('gamification.unit.assignmentConditions', $gamificationUnit->id) }}">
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
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-11">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>رویداد</label>
                                    <select name="event" id="event">
                                        <option
                                            value="id" {{ old('event') == 'test' || (! isset($gamificationUnitAssignmentCondition)
                                                            || ! $gamificationUnitAssignmentCondition->event == 'test')  ? 'selected' : '' }}>test</option>
                                        <option
                                            value="user_id" {{ old('event') == 'test32' || (isset($gamificationUnitAssignmentCondition)
                                                                && $gamificationUnitAssignmentCondition->event == 'test32')  ? 'selected' : '' }}>test32</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>ستون id کاربر</label>
                                    <select name="user_id_column" id="user_id_column">
                                        <option
                                            value="id" {{ old('user_id_column') == 'id' || (! isset($gamificationUnitAssignmentCondition)
                                                            || ! $gamificationUnitAssignmentCondition->user_id_column == 'id')  ? 'selected' : '' }}>id</option>
                                        <option
                                            value="user_id" {{ old('user_id_column') == 'user_id' || (isset($gamificationUnitAssignmentCondition)
                                                                && $gamificationUnitAssignmentCondition->user_id_column == 'user_id')  ? 'selected' : '' }}>user_id</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input">
                                    <input type="number" name="count" value="{{ $gamificationUnitAssignmentCondition->count ?? '' }}">
                                    <label>تعداد</label>
                                </div>
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn-primary w-100">ذخیره</button>
                            </div>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
@endsection
