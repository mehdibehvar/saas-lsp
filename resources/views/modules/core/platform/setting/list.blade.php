@extends('layouts.base')@if(isset($modules[$module]) && $module === 'crm')
                <div class="content tab-content padding">
                    <form method="post" action="{{safe_route('core.notify.api.admin.v3.sms-code.store')}}"
                          data-jsc="ajax-form"
                          data-after-success="refresh">
                        @csrf
                        <h3 class="title">تعریف کد جدید</h3>
                        <div class="input-group mt-2">
                            <input type="number" name="code" placeholder="کد">
                            <input type="text" name="description" placeholder="توضیحات">
                            <input type="hidden" name="entity_type" value="lms_products">
                            <select name="entity_id" class="select2 product_search">
                            </select>
                            <button type="submit" class="text-primary">ذخیره</button>
                        </div>
                    </form>
                    <div class="mt-5">
                        <div class="d-flex align-items-center my-2 justify-content-between">
                            <h3 class="title">کدهای فعال</h3>
                            <input class="sm w-25" type="text" id="search" placeholder="جستجو کنید ...">
                        </div>
                        @forelse($smsCodes as $sms)
                            @relativeInclude('partials._setting-sms-code-form')
                        @empty
                            آیتمی یافت نشد!
                        @endforelse
                    </div>
                </div>
            @endif
@section('title', 'تنظیمات ماژول ' . $modules[$module] ?? '')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات '.($modules[$module] ?? '')])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info ">
                <a class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات ماژول {{ $modules[$module] ?? '' }}</span>
                    </div>
                </a>
            </div>
            <div class="content padding-x tab-content active" data-jsc="tabs">
                @if(!$settings->isEmpty())
                    @relativeInclude('partials._setting-form')
                @else
                    <p class="alert bg-warning sm">در حال حاضر برای ماژول {{ $modules[$module] ?? '' }} تنظیماتی وجود
                        ندارد.</p>
                @endif
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function () {
            $('textarea.pretty-json').each(function (index, element) {
                let ugly = element.value,
                    obj = JSON.parse(ugly),
                    pretty = JSON.stringify(obj, undefined, 4);
                element.value = pretty;
            })
        })
    </script>
@endsection

