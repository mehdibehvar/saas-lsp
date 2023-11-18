@extends('layouts.base')
@section('title', 'افزودن سازمان')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('app.organization.list') => 'مدیریت سازمان‌ها', 'افزودن سازمان'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">افزودن سازمان</span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ isset($organization) ? route('app.organization.update', $organization->id) : route('app.organization.store') }}">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{ route('app.organization.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-11">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa" value="{{ $organization->name_fa ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <label>نام انگلیسی</label>
                                    <input type="text" name="name_en" value="{{ $organization->name_en ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <input type="text" class="ltr" name="slug" value="{{ $organization->slug ?? '' }}">
                                    <label class="ltr" style="min-width: 60px;">Slug</label>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <label for="parent_id">سازمان مادر</label>
                                    <select name="parent_id" id="parent_id">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach($organizations as $id => $name_fa)
                                            <option
                                                {{ isset($organization) && $organization->parent_id == $id ? 'selected' : '' }}
                                                value="{{ $id }}">{{ $name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <label>نوع</label>
                                    <select name="type" id="type">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach(\App\Modules\Organization\Enums\OrganizationType::cases() as $case)
                                            <option
                                                {{ isset($organization) && $organization->type == $case ? 'selected' : '' }}
                                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="input-group">
                                    <label>اندازه</label>
                                    <select name="size" id="size">
                                        <option value="">انتخاب کنید ...</option>
                                        @foreach(\App\Modules\Organization\Enums\OrganizationSize::cases() as $case)
                                            <option
                                                {{ isset($organization) && $organization->size == $case ? 'selected' : '' }}
                                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>حداکثر درصد تخفیف</label>
                                    <input type="text" name="max_discount_percent"
                                           value="{{ $organization->max_discount_percent ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-8 col-12">
                                <div class="input-group">
                                    <label>ناظران سازمان</label>
                                    <select name="supervisors_id" id="supervisors" multiple="multiple" class="select2"></select>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea name="description" rows="3"
                                          placeholder="توضیحات">{!! $organization->description ?? '' !!}</textarea>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <label class="btn w-100 full position-relative" for="logo_url">
                                    <i class="si-paperclip-r"></i> لوگو
                                    <input type="file" name="logo_url" id="logo_url" class="d-none">
                                </label>
                            </div>
                            <div class="col-lg-2 col-md-3 col-4 me-auto d-flex">
                                <button type="submit" class="btn-primary px-5 me-auto">ایجاد تاپیک
                                    <i class="si-arrow-left-r"></i>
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
    <script type="module">
        $(document).ready(function () {
            $('#supervisors').select2({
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
                                text: item.display_name + ' ' + item.email,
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
