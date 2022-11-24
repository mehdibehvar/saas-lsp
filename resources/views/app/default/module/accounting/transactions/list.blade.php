@extends('app.default.layout.base')
@section('title', 'تراکنش‌ها')
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="transparent">
                <div class="card-info grid row row-fix">
                    <div class="col-xl-3 col-sm-6">
                        <div class="item lg active" style="--bg-active: var(--primary-5);--color-active: var(--primary)">
                            <i class="icon si-credit-card-income"></i>
                            <div class="text">
                                <span class="title">۱,۷۳۶,۷۲۵,۳۶۳</span>
                                <span class="subtitle">مجموع درآمدها</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="item lg active" style="--bg-active: var(--danger-5);--color-active: var(--danger)">
                            <i class="icon si-credit-card-minus"></i>
                            <div class="text">
                                <span class="title">۲۸۷,۴۲۰,۷۶۵</span>
                                <span class="subtitle">مجموع مالیات</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="item lg active" style="--bg-active: var(--success-5);--color-active: var(--success)">
                            <i class="icon si-pos"></i>
                            <div class="text">
                                <span class="title">۱,۳۷۹,۶۲۷,۸۸۵</span>
                                <span class="subtitle">مجموع انصرافی ها</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="item lg active" style="--bg-active: var(--warning-5);--color-active: var(--warning)">
                            <i class="icon si-credit-card-outcome"></i>
                            <div class="text">
                                <span class="title">۲۸۷,۴۲۰,۷۶۵</span>
                                <span class="subtitle">سهم مدرسین (اشتباهه،ریفاندز!)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header row align-items-center">
                    @include('app.default.components.general.search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2','input_class' => ''])
                    <div class="col-9 d-flex d-sm-none">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-6 col-md-8 col-sm-11 me-auto d-none d-sm-inline filter-content">
                        <form class="row" action="" method="get">
                            <div class="col-sm-5 col-6">
                                <select name="subject" class="sm">
                                    <option value="">نوع تراکنش</option>
                                    <option value="1">درآمد سون لرن</option>
                                    <option value="3">برگشتی</option>
                                    <option value="4">سهم مدرس</option>
                                    <option value="5">سهم نماینده</option>
                                    <option value="2">مالیات</option>
                                    <option value="6">پرداخت حقوق ماهانه</option>
                                    <option value="7">هزینه عمومی</option>
                                    <option value="8">پرداختی به کاربر</option>
                                </select>
                            </div>
                            <div class="col-sm-5 col-6">
                                <select name="product_id" class="sm">
                                    <option value="">دوره</option>
                                    <option value="1">متخصص فلاتر</option>
                                    <option value="3">متخصص PHP </option>
                                    <option value="5">جاوا اسکریپت خالص </option>
                                    <option value="6">متخصص NodeJS </option>
                                    <option value="7">متخصص React </option>
                                    <option value="9">آموزش الکترون جی اس مقدماتی </option>
                                    <option value="12">متخصص اندروید</option>
                                    <option value="13">متخصص طراحی وب</option>
                                    <option value="14">متخصص UI  </option>
                                    <option value="15">متخصص پایتون توسعه وب</option>
                                    <option value="16">متخصص علم داده </option>
                                    <option value="17">متخصص لاراول</option>
                                    <option value="21">الفبای برنامه نویسی</option>
                                    <option value="24">متخصص جاوا </option>
                                    <option value="25">الگوهای طراحی حرفه ای </option>
                                    <option value="26">متخصص ASP.NET </option>
                                    <option value="29">متخصص مهندسی داده و بیگ دیتا</option>
                                    <option value="33">آمار کاربردی </option>
                                    <option value="37">متخصص لینوکس </option>
                                    <option value="38">ماشین لرنینگ</option>
                                    <option value="41">وبینار مسیر یادگیری جاوا</option>
                                    <option value="43">برنامه نویسی کودک و نوجوان </option>
                                    <option value="46">متخصص  وردپرس 1401 </option>
                                    <option value="50">مهارت های یادگیری هوشمندانه </option>
                                    <option value="52">وبینار آموزش داکر برای استفاده در محیط توسعه لوکال</option>
                                    <option value="54">وبینار تفسیرپذیری مدل های ماشین لرنینگ</option>
                                    <option value="56">وبینار ارتباط بین DevOps و Agile</option>
                                    <option value="57">وبینار آشنایی با مسیر یادگیری ماشین لرنینگ</option>
                                    <option value="59">وبینار آشنایی با رهبری تکنولوژی </option>
                                    <option value="60">وبینار آشنایی با مسیر یادگیری ASP.NET</option>
                                    <option value="61">وبینار آشنایی با مسیر شغلی مدیریت محصول</option>
                                </select>
                            </div>
                            <div class="col-sm-2">
                                <button class="btn-primary sm w-100" type="submit">فیلتر</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="content">
                    @for($i = 1; $i <= 10; $i++)
                        @include('app.default.module.accounting.transactions.partials._transaction-item')
                    @endfor
                </div>
            </section>
        </section>
    </div>
@endsection
