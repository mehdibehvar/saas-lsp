@extends('layouts.base')
@php($title = isset($dashboard) ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('dashboard.manager.list') => 'مدیریت داشبورد ها', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span
                            class="title">{{ isset($dashboard) ? 'ویرایش ' . $dashboard->name : 'افزودن پرسونا' }}</span>
                    </div>
                </div>
            </div>

            <form class="content" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ isset($dashboard) ? route('dashboard.manager.update', $dashboard->id) : route('dashboard.manager.store') }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ route('dashboard.manager.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-12">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa" value="{{ $dashboard->name_fa ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>نام انگلیسی</label>
                                    <input type="text" name="name_en" value="{{ $dashboard->name_en ?? '' }}"
                                           class="ltr">
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <input type="text" name="slug" value="{{ $dashboard->slug ?? '' }}"
                                           class="ltr slugify">
                                    <label style="min-width: auto">Slug</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="input-group">
                                    <label>نقش‌های مجاز</label>
                                    <select name="allowed_roles[]" multiple id="allowed_roles" class="select2">
                                        @if(isset($dashboard) && $dashboard->allowed_roles && count($dashboard->allowed_roles) > 0)
                                            @foreach($dashboard->allowedRoles() as $position)
                                                <option value="{{ $position->name_en }}"
                                                        selected="selected">{{ $position->name_fa }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="input-group">
                                    <label>کاربران مجاز</label>
                                    <select name="allowed_users[]" multiple id="allowed_users" class="select2">
                                        @if(isset($dashboard) && $dashboard->allowed_users && count($dashboard->allowed_users) > 0)
                                            @foreach($dashboard->allowedUsers() as $user)
                                                <option value="{{ $user->id }}"
                                                        selected="selected">{{ $user->display_name }}
                                                    -{{ $user->email }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <p>ویجت های این داشبورد را انتخاب کنید:</p>
                            <div class="gap-0">
                                <div class="card-grid-activable" style="--item-w: 170px !important">
                                    @foreach($widgets as $widget)
                                        <div>
                                            <input type="checkbox" name="widgets[]" value="{{ $widget->id }}"
                                                   class="switch cursor-pointer"
                                                {{ isset($dashboard) && in_array($widget->id, $dashboard->widgets->pluck('id')->toArray()) ? 'checked' : '' }}>
                                            <img src="{{ Vite::asset($widget->payload['thumbnail']) }}" alt="">
                                            <span class="title">{{ $widget->title }}</span>
                                            <div class="shape"></div>
                                            <div class="toggle-input"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_active" {{ isset($dashboard) && $dashboard->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال
                                </label>
                            </div>
                            <div class="col-sm-4 d-flex align-items-center">
                                <div class="input-group ms-3">
                                    <label style="min-width: auto">ترتیب</label>
                                    <input type="number" name="order" class="en-number"
                                           value="{{ $dashboard->order ?? '' }}">
                                </div>
                                <button type="submit" class="btn-primary px-5 me-auto">
                                    <span>ذخیره</span><i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::ckeditor-mini')
    <script type="module">
        $(document).ready(function () {
            $('#allowed_roles').select2({
                ajax: {
                    url: '{{ route('hr.position.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.name_en,
                                text: item.name_fa,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#allowed_users').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name + ' - ' + item.email,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
