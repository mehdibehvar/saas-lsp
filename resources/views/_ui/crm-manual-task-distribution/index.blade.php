@extends('layouts.base')

@section('body-class', 'page-crm-manual-task-distribution')
@section('title', 'توزیع دستی تسک')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard' => true])
        @slot('items', [route('dashboard') => 'داشبورد', 'توزیع دستی تسک'])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section class="parent flex-row">
            <section>
                <div class="header p-0 card-info sticky-header">
                <span class="item active">
                    <span class="title fw-700">
                        <span class="d-flex">توزیع <span class="d-none d-sm-flex">دستی تسک</span></span>
                        <span class="xs badge-primary bg-primary-50 rounded me-2" id="tr-count">0</span>
                    </span>
                </span>
                    <div class="item py-0 me-auto">
                        <input id="tr-search-input" class="sm" type="text" placeholder="جستجو در لیست...">
                    </div>
                </div>
                <div class="content" style="height: calc(100vh - 65px - var(--navbar-height)) !important" data-simplebar data-simplebar-direction="rtl">
                    <div class="table-responsive">
                        <table class="striped primary header-sm" id="task-table">
                            <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="select-all-tr-checkbox">
                                </th>
                                <th>نام</th>
                                <th>موبایل</th>
                                <th>محصول</th>
                                <th class="text-center">قیمت</th>
                                <th class="text-center">سورس</th>
                                <th class="text-center">تابع</th>
                            </tr>
                            </thead>
                            <tbody>
                            @for($i=0;$i<=15;$i++)
                                <tr>
                                    <td class="">
                                        <input class="top-pos-4 position-relative tr-checkbox" type="checkbox">
                                    </td>
                                    <td>
                                        <img src="{{  Vite::image('demo/avatar/'.($i+1).'.png') }}" alt="{{ FAKER('full_name') }}" class="avatar">
                                        <span class="mark">{{ FAKER('full_name') }}</span>
                                    </td>
                                    <td><small class="d-inline t-subtitle mark">{{ FAKER('mobile') }}</small></td>
                                    <td class="sort" data-sort-target="{{ FAKER('course') }}">
                                        <img src="{{  Vite::image('demo/language/'.(rand(1,5)).'.svg') }}" alt="{{ FAKER('course') }}" class="avatar border-radius-0">
                                        <small class="d-inline t-subtitle mark">{{ FAKER('course') }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="t-subtitle">{{ FAKER('price') }}</span>
                                    </td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">
                                        <button class="btn-circle xs si-trash transparent" data-jsc="modal#action-modal" data-modal='{"action":"","method":"delete","backurl":"","header":"حذف تسک","message":"آیا قصد دارید این تسک را حذف کنید؟","btn":"حذف"}'></button>
                                    </td>
                                </tr>
                            @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <section class="sm position-relative overflow-hidden drawer-section">
                <div class="header p-0 card-info sticky-header">
                    <span class="item py-1 w-100">
                    <span class="title fw-700" id="tr-checkbox-count">
                        ۰ تسک انتخاب شده
                    </span>
                        <div class="btn btn-circle sm si-filter-2 me-auto" id="show-tasks-by-period" data-tooltip="نمایش به تفکیک دوره"></div>
                </span>
                </div>
                <div class="content" style="height: calc(100vh - 65px - var(--navbar-height)) !important" data-simplebar data-simplebar-direction="rtl">
                    <div class="d-flex align-items-stretch flex-column gap-4 w-100">
                        <div class="d-block mb-neg-10">
                        </div>
                        <table id="tasks-by-period-result" class="striped primary header-sm mt-neg-20 d-none">
                        </table>
                        <div class="d-flex align-items-stretch flex-column gap-3 w-100 padding-x mt-2 mt-sm-0">
                            <select id="owner_candidates" name="distribution_plan[owner_candidates][]"
                                    class="select2-standard" data-placeholder="دریافت کنندگان"
                                    data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">

                            </select>
                            <select name="dispatcher_duration" class="select2"
                                    data-placeholder="بازه زمانی توزیع"
                                    data-minimum-results-for-search="Infinity">
                                <option value="">بازه زمانی توزیع</option>
                                <option value="1">توزیع در ۱ ساعت</option>
                                <option value="3">توزیع در ۳ ساعت</option>
                                <option value="12">توزیع در ۱۲ ساعت</option>
                                <option value="24">توزیع در ۱ روز</option>
                                <option value="48">توزیع در ۲ روز</option>
                                <option value="72">توزیع در ۳ روز</option>
                                <option value="120">توزیع در ۵ روز</option>
                                <option value="168">توزیع در ۷ روز</option>
                                <option value="720">توزیع در ۳۰ روز</option>
                            </select>
                            <label class="mt-1 mb-3">
                                <input type="checkbox">
                                از توزیع اطمینان دارم
                            </label>
                            <button class="btn-success sm w-100" type="submit">
                                توزیع
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div id="form-task-disable">
                    <i class="avatar xxl si-alert-circle"></i>
                    <span class="t-title">شما هیچ تسکی انتخاب نکرده اید</span>
                    <small class="t-subtitle mt-neg-10 text-white op-50 lh-2-25">از لیست روبرو حداقل یک تسک را انتخاب کنید تا فرم برای شما فعال شود</small>

                </div>
            </section>
        </section>
    </div>

    <div id="section-sticky-tabs" class="fixed-bottom d-lg-none">
        <div class="row justify-content-end">
            <div class="col-md-3 col-sm-5">
                <button class="drawer-section-btn btn-primary w-100">
                    توزیع تسک‌ها
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>


@endsection

@section('modals')

    @include('Component::action-modal')
@endsection

@push('scripts')
    @include('Script::date-picker')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/crm-manual-task/main.js') }}"></script>
@endpush
