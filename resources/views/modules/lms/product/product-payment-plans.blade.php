@extends('layouts.base')
@section('title', 'پلن‌های پرداختی دوره '.FAKER('course'))
@section('content')
    <div class="dash-content p-stable">
        <section class="parent" style="max-width: 1024px;margin-right: auto;margin-left: auto;">
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <div class="text">
                            <span class="title">ویرایش پلن های پرداختی دوره</span>
                        </div>
                    </div>
                </div>
                <div class="content padding">
                    <form action="/app/payment-plan/add" method="post" class="row ajax-form"
                          data-after-success="refresh">
                        <input type="hidden" name="product_id" value="63">
                        <div class="col-lg-4 col-sm-6">
                            <div class="input-group">
                                <select name="is_global">
                                    <option value="1">عمومی</option>
                                    <option value="0" selected="">خصوصی</option>
                                </select>
                                <input name="title" type="text" placeholder="عنون (مثلا ۱۰ نفر اول)">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <select name="installment_count">
                                    <option value="1">نقدی</option>
                                    <option value="2">۲ قسط</option>
                                    <option value="3">۳ قسط</option>
                                    <option value="4">۴ قسط</option>
                                    <option value="5">۵ قسط</option>
                                    <option value="6">۶ قسط</option>
                                    <option value="7">۷ قسط</option>
                                    <option value="8">۸ قسط</option>
                                    <option value="9">۹ قسط</option>
                                    <option value="10">۱۰ قسط</option>
                                    <option value="11">۱۱ قسط</option>
                                    <option value="12">۱۲ قسط</option>
                                </select>
                                <select name="installment_period" title="فاصله بین اقساط">
                                    <option value="0" selected="">یکباره</option>
                                    <option value="1">هر ماه</option>
                                    <option value="2">هر ۲ ماه</option>
                                    <option value="3">هر ۳ ماه</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-9 col-9">
                            <div class="input-group">
                                <label>فاصله قیمتی:</label>
                                <input name="price_distance" type="text" value="0" class="ltr text-center"
                                       data-base-price="0">
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-3 col-3 text-start ltr">
                            <del class="bplive text-danger fs-7">0</del>
                            <br>
                            <span class="pplive fw-700 text-success">20,000</span>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="start_date" class="datepicker ltr pdp-el">
                                <label>تاریخ شروع:</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="end_date" class="datepicker ltr pdp-el">
                                <label>تاریخ پایان:</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="number" name="limit" class="text-center" autocomplete="off">
                                <label>ظرفیت:</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="input textarea">
                                <textarea name="description" class="cmp-field cmp-field-border" rows="3"></textarea>
                                <label>توضیحات</label>
                            </div>
                        </div>
                        <div class="col-12 me-auto">
                            <button class="btn-primary float-start px-5" type="submit">
                                ذخیره
                            </button>
                            <div class="col-lg-12 ajax-response text-start mt-2"></div>
                        </div>
                    </form>
                </div>
            </section>
            <div class="line-separator primary">
                ویرایش پلن های پرداختی دوره
            </div>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <div class="text">
                            <span class="title">
                                پلن ۱ - نقدی
                            </span>
                        </div>
                    </div>
                    <div class="item">
                        <div class="text d-flex">
                            <span class="title">
                                (قیمت پایه بدون تخفیف)
                            </span>
                        </div>
                    </div>
                </div>
                <div class="content padding">
                    <form action="/app/payment-plan/add" method="post" class="row ajax-form"
                          data-after-success="refresh">
                        <input type="hidden" name="product_id" value="63">
                        <div class="col-lg-4 col-sm-6">
                            <div class="input-group">
                                <select name="is_global">
                                    <option value="1">عمومی</option>
                                    <option value="0" selected="">خصوصی</option>
                                </select>
                                <input name="title" type="text" placeholder="عنون (مثلا ۱۰ نفر اول)">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <select name="installment_count">
                                    <option value="1">نقدی</option>
                                    <option value="2">۲ قسط</option>
                                    <option value="3">۳ قسط</option>
                                    <option value="4">۴ قسط</option>
                                    <option value="5">۵ قسط</option>
                                    <option value="6">۶ قسط</option>
                                    <option value="7">۷ قسط</option>
                                    <option value="8">۸ قسط</option>
                                    <option value="9">۹ قسط</option>
                                    <option value="10">۱۰ قسط</option>
                                    <option value="11">۱۱ قسط</option>
                                    <option value="12">۱۲ قسط</option>
                                </select>
                                <select name="installment_period" title="فاصله بین اقساط">
                                    <option value="0" selected="">یکباره</option>
                                    <option value="1">هر ماه</option>
                                    <option value="2">هر ۲ ماه</option>
                                    <option value="3">هر ۳ ماه</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-9 col-9">
                            <div class="input-group">
                                <label>فاصله قیمتی:</label>
                                <input name="price_distance" type="text" value="0" class="ltr text-center"
                                       data-base-price="0">
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-3 col-3 text-start ltr">
                            <del class="bplive text-danger fs-7">0</del>
                            <br>
                            <span class="pplive fw-700 text-success">20,000</span>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="start_date" class="datepicker ltr pdp-el">
                                <label>تاریخ شروع:</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="end_date" class="datepicker ltr pdp-el">
                                <label>تاریخ پایان:</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="number" name="limit" class="text-center" autocomplete="off">
                                <label>ظرفیت:</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="input textarea">
                                <textarea name="description" class="cmp-field cmp-field-border" rows="3"></textarea>
                                <label>توضیحات</label>
                            </div>
                        </div>
                        <div class="col-12 me-auto">
                            <button class="btn-primary float-start px-5" type="submit">
                                ذخیره
                            </button>
                            <div class="col-lg-12 ajax-response text-start mt-2"></div>
                        </div>
                    </form>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
@endsection
