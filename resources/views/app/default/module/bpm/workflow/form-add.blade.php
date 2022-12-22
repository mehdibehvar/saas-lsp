@extends('app.default.layout.base')
@section('title', 'افزودن فرایند')
@section('content')
    <div class="dash-content">
        <section class="min-h-fit">
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-elements-4"></i>
                    <div class="text">
                        <span class="title">افزودن فرایند</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="{{ route('bpm.workflow.save') }}">
                @csrf
                <div class="row pt-0 pt-md-4">
                    <div class="col-12 padding-x">
                        <div class="row mt-3 align-items-center">
                            <div class="line-separator first">
                                اطلاعات و سطح دسترسی فرایند
                            </div>
                            <div class="col-md-6">
                                <div class="input">
                                    <input type="text" name="name_fa">
                                    <label>نام فارسی فرایند</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input ltr">
                                    <label>workflow slug</label>
                                    <input class="ltr" type="text" name="name_en">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="input-group">
                                    <label>حداکثر زمان انجام (ساعت)</label>
                                    <input type="text" class="ltr" placeholder="به ساعت،‌ برای مثال: 2" name="timeout">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="input-group">
                                    <label>ایجاد کنندگان مجاز</label>
                                    <select name="allowed_initiators[]" id="" class="select-js-can-create-tasks">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="input-group">
                                    <label>مدیران این فرایند</label>
                                    <select name="allowed_roles[]" id="" class="select-js-can-management-tasks">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-success float-start">ایجاد فرایند</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-can-create-tasks').magicSuggest({
            placeholder: 'افراد مورد نظر را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-can-management-tasks').magicSuggest({
            placeholder: 'افراد مورد نظر را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-position').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-icon').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-authorized-persons').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-event').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-step').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-template').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
