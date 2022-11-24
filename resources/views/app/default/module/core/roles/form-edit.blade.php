@extends('app.default.layout.base')
@section('title', 'ویرایش سطح دسترسی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-3 ltr me-auto">
                    <a href="" class="btn-circle sm si-shield-check" title="نمایش همه نقش ها"></a>
                </div>
                <div class="col-xl-2 col-md-3 col-sm-5 col-9">
                    <select name="" id="" class="select-js-filter">
                    </select>
                </div>
            </div>
            <div class="content">
                <div class="row justify-content-center mx-0">
                    <form class="col-lg-7 text-center" action="/app/caps/update" data-after-success="refresh" method="post" class="ajax-form">
                        <input type="hidden" name="role_slug" value="education_manager">
                        <div class="card-info grid text-end">
                            <div class="item lg active w-100">
                                <i class="icon si-shield-check"></i>
                                <div class="text">
                                    <span class="title">مدیر آموزش</span>
                                    <span class="subtitle">education_manager</span>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="flex-align-item-center">
                                <thead>
                                <tr>
                                    <th>
                                        وضعیت دسترسی
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_my_income">
                                        </label>
                                        <span class="text-end lh-1-5">صفحه درآمدهای من</span>
                                        <span class="me-auto text-secondary-70">access_my_income</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_management_menu">
                                        </label>
                                        <span class="text-end lh-1-5">دسترسی منوی مدیریت</span>
                                        <span class="me-auto text-secondary-70">access_management_menu</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_sales_info">
                                        </label>
                                        <span class="text-end lh-1-5">آمار فروش</span>
                                        <span class="me-auto text-secondary-70">access_sales_info</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_revenue_info">
                                        </label>
                                        <span class="text-end lh-1-5">اطلاعات هزینه و درآمد</span>
                                        <span class="me-auto text-secondary-70">access_revenue_info</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_accounting_info">
                                        </label>
                                        <span class="text-end lh-1-5">حسابداری مدرسین و نمایندگان</span>
                                        <span class="me-auto text-secondary-70">access_accounting_info</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_roles">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت نقش ها</span>
                                        <span class="me-auto text-secondary-70">manage_roles</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_settings">
                                        </label>
                                        <span class="text-end lh-1-5">تنظیمات</span>
                                        <span class="me-auto text-secondary-70">access_settings</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_orders_menu" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">دسترسی منوی سفارش ها</span>
                                        <span class="me-auto text-secondary-70">access_orders_menu</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_invoices">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت فاکتورها</span>
                                        <span class="me-auto text-secondary-70">manage_invoices</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_coupons">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت تخفیف ها</span>
                                        <span class="me-auto text-secondary-70">manage_coupons</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_orders">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت سفارش ها</span>
                                        <span class="me-auto text-secondary-70">manage_orders</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_enrollments" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت اشتراک ها</span>
                                        <span class="me-auto text-secondary-70">manage_enrollments</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_refunds">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت انصراف ها</span>
                                        <span class="me-auto text-secondary-70">manage_refunds</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_users" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت کاربران و سوییچ به حساب کاربری آن ها</span>
                                        <span class="me-auto text-secondary-70">manage_users</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_education_menu" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">دسترسی منوی آموزش</span>
                                        <span class="me-auto text-secondary-70">access_education_menu</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_categories" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت مهارت ها</span>
                                        <span class="me-auto text-secondary-70">manage_categories</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_products" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت محصولات</span>
                                        <span class="me-auto text-secondary-70">manage_products</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="list_products">
                                        </label>
                                        <span class="text-end lh-1-5">دیدن لیست محصولات</span>
                                        <span class="me-auto text-secondary-70">list_products</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="edit_products_content">
                                        </label>
                                        <span class="text-end lh-1-5">ویرایش محتوای مارکتینگی محصولات</span>
                                        <span class="me-auto text-secondary-70">edit_products_content</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_teachers" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت مدرسین، منتورها و پشتیبان ها</span>
                                        <span class="me-auto text-secondary-70">manage_teachers</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="access_quality_control" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">آمار کنترل کیفی دوره ها</span>
                                        <span class="me-auto text-secondary-70">access_quality_control</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_events" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت ایونت ها</span>
                                        <span class="me-auto text-secondary-70">manage_events</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_reviews" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت و ثبت فیدبک مشتریان</span>
                                        <span class="me-auto text-secondary-70">manage_reviews</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="manage_faqs" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">مدیریت سوالات متداول</span>
                                        <span class="me-auto text-secondary-70">manage_faqs</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="use_uploader" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">استفاده از آپلودر سایت</span>
                                        <span class="me-auto text-secondary-70">use_uploader</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2">
                                        <label>
                                            <input class="switch" type="checkbox" name="caps[]" value="team_member" checked="">
                                        </label>
                                        <span class="text-end lh-1-5">عضو تیم کاری سون لرن</span>
                                        <span class="me-auto text-secondary-70">team_member</span>
                                    </td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                        <button class="btn-primary mt-5" type="submit">ذخیره و ارسال</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'انتخاب نقش کاربری...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
