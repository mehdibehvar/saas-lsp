@extends('layouts.base')
@section('title', 'افزودن/ویرایش تیم')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['افزودن/ویرایش تیم'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش تیم</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" method="POST" action="{{ safe_route('hr.team.create-or-update') }}"
                  data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="team_id" value="{{ $team->id ?? '' }}">
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group ltr">
                                    <label>Latin Name</label>
                                    <input type="text" name="name_en">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>مدیر</label>
                                    <select name="manger_id" class="select2" data-placeholder="انتخاب کنید...">
                                        <option></option>
                                        @foreach($managers as $manager)
                                            <option value="{{ $manager->id }}">{{ $manager->full_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label class="min-w-fit">آیکون</label>
                                    <div class="dropdown select show">
                                        <input type="text" placeholder="انتخاب کنید ...">
                                        <ul class="menu">
                                            @for($i=0;$i<10;$i++)
                                                <label>
                                                    <input type="radio" name="icon">
                                                    <i class="{{ FAKER('course_icon') }}"></i>{{ FAKER('course_icon') }}
                                                </label>
                                            @endfor
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label class="min-w-fit">رنگ</label>
                                    <div class="dropdown select show">
                                        <input type="text" placeholder="انتخاب کنید ...">
                                        <ul class="menu">
                                            <label>
                                                <input type="radio" name="color">
                                                <i class="si-sticker" style="color: blue"></i> blue
                                            </label>
                                            <label>
                                                <input type="radio" name="color">
                                                <i class="si-sticker" style="color: rosybrown"></i> rosybrown
                                            </label>
                                            <label>
                                                <input type="radio" name="color">
                                                <i class="si-sticker" style="color: purple"></i> purple
                                            </label>
                                            <label>
                                                <input type="radio" name="color">
                                                <i class="si-sticker" style="color: lightseagreen"></i> lightseagreen
                                            </label>
                                            <label>
                                                <input type="radio" name="color">
                                                <i class="si-sticker" style="color: saddlebrown"></i> saddlebrown
                                            </label>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-sm-3 me-auto mt-4">
                                        <button type="submit" class="btn-primary w-100">
                                            ذخیره
                                            <i class="si-arrow-left-r"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
@endsection
