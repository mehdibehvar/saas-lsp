@extends('layouts.base')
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
                @if(isset($modules[$module]) && $module === 'crm')
                    <a class="item">
                        <i class="icon si-comments"></i>
                        <div class="text">
                            <span class="title">کدهای پیامکی</span>
                        </div>
                    </a>
                @endif
            </div>
            <div class="content padding-x tab-content active" data-jsc="tabs">
                @if(!$settings->isEmpty())
                    @relativeInclude('partials._setting-form')
                @else
                    <p class="alert bg-warning sm">در حال حاضر برای ماژول {{ $modules[$module] ?? '' }} تنظیماتی وجود
                        ندارد.</p>
                @endif
            </div>
            @if(isset($modules[$module]) && $module === 'crm')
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
            $('.product_search').select2({
                selectionCssClass: "sm w-100",
                containerCssClass: "sm w-100",
                placeholder: 'انتخاب دوره',
                ajax: {
                    url: '<?php echo safe_route('lms.product.search'); ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            product_search_keyword: params.term,
                            without_chapters: true,
                            per_page: 20,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            if (item.item_type == 'product') {
                                return {
                                    id: item.id,
                                    text: 'دوره: ' + item.title,
                                };
                            }
                        });
                        return {
                            results: results,
                        };
                    },
                }
            });
            $('#search').on('input', function () {
                let searchText = $(this).val().toLowerCase();
                $('.list-row').each(function () {
                    let code = $(this).find('input[name="code"]').val().toLowerCase();
                    let description = $(this).find('input[name="description"]').val().toLowerCase();
                    let entityTitle = $(this).find('.select2 option:selected').text().toLowerCase();
                    if (code.includes(searchText) || description.includes(searchText) || entityTitle.includes(searchText)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        })
    </script>
@endsection

