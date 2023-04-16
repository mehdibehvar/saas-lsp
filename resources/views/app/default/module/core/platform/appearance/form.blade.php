@extends('app.default.layout.base')
@section('title', 'ویرایش دیزاین‌سیستم')
@section('content')
    <style>
        :root{
            --primary: #2978a0;
            --primary-85: #498cae;
            --primary-70: #69a1bd;
            --primary-60: #7faec6;
            --primary-50: #94bcd0;
            --primary-40: #a9c9d9;
            --primary-30: #bfd7e3;
            --primary-20: #d4e4ec;
            --primary-15: #dfebf1;
            --primary-10: #eaf2f6;
            --primary-7: #f0f6f8;
            --primary-5: #f4f8fa;
            --primary-3: #f9fbfc;
            --primary-2: #fbfcfd;
            --primary-1: #fdfefe;
            --secondary: #253031;
            --secondary-85: #464f50;
            --secondary-70: #666e6f;
            --secondary-60: #7c8383;
            --secondary-50: #929898;
            --secondary-40: #a8acad;
            --secondary-30: #bec1c1;
            --secondary-20: #d3d6d6;
            --secondary-15: #dee0e0;
            --secondary-10: #e9eaea;
            --secondary-7: #f0f1f1;
            --secondary-5: #f4f5f5;
            --secondary-3: #f8f9f9;
            --secondary-2: #fbfbfb;
            --secondary-1: #fdfdfd;
            --success: #315659;
            --success-85: #506f72;
            --success-70: #6f898b;
            --success-60: #839a9b;
            --success-50: #98abac;
            --success-40: #adbbbd;
            --success-30: #c1cccd;
            --success-20: #d6ddde;
            --success-15: #e0e6e6;
            --success-10: #eaeeee;
            --success-7: #f1f3f3;
            --success-5: #f5f7f7;
            --success-3: #f9fafa;
            --success-2: #fbfcfc;
            --success-1: #fdfdfd;
            --warning: #BCAB79;
            --warning-85: #c6b88d;
            --warning-70: #d0c4a1;
            --warning-60: #d7cdaf;
            --warning-50: #ded5bc;
            --warning-40: #e4ddc9;
            --warning-30: #ebe6d7;
            --warning-20: #f2eee4;
            --warning-15: #f5f2eb;
            --warning-10: #f8f7f2;
            --warning-7: #faf9f6;
            --warning-5: #fcfbf8;
            --warning-3: #fdfcfb;
            --warning-2: #fefdfc;
            --warning-1: #fefefe;
            --danger: #bc7979;
            --danger-85: #c68d8d;
            --danger-70: #d0a1a1;
            --danger-60: #d7afaf;
            --danger-50: #debcbc;
            --danger-40: #e4c9c9;
            --danger-30: #ebd7d7;
            --danger-20: #f2e4e4;
            --danger-15: #f5ebeb;
            --danger-10: #f8f2f2;
            --danger-7: #faf6f6;
            --danger-5: #fcf8f8;
            --danger-3: #fdfbfb;
            --danger-2: #fefcfc;
            --danger-1: #fefefe;
        }
    </style>

    <div class="dash-content p-stable">
        <section class="lg">
            <div class="header p-0 card-info position-relative">
                <div class="item active">
                    <i class="icon si-brush"></i>
                    <div class="text">
                        <span class="title">دیزاین‌سیستم</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <div class="row mb-5 mt-2">
                    <div class="col-12">
                        <div class="design-system-banner w-100 shadow border-radius-0 border-radius-0">
                            <div class="banner" style="background: var(--primary)">
                                Primary
                            </div>
                            <div class="footer">
                                <div style="background: var(--primary-1)">۱</div>
                                <div style="background: var(--primary-2)">۲</div>
                                <div style="background: var(--primary-3)">۳</div>
                                <div style="background: var(--primary-5)">۵</div>
                                <div style="background: var(--primary-7)">۷</div>
                                <div style="background: var(--primary-10)">۱۰</div>
                                <div style="background: var(--primary-15)">۱۵</div>
                                <div style="background: var(--primary-20)">۲۰</div>
                                <div style="background: var(--primary-30)">۳۰</div>
                                <div style="background: var(--primary-40)">۴۰</div>
                                <div style="background: var(--primary-50)">۵۰</div>
                                <div style="background: var(--primary-60)">۶۰</div>
                                <div style="background: var(--primary-70)">۷۰</div>
                                <div style="background: var(--primary-85)">۸۵</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="design-system-banner w-100 shadow border-radius-0">
                            <div class="banner" style="background: var(--secondary)">
                                Secondary
                            </div>
                            <div class="footer">
                                <div style="background: var(--secondary-1)">۱</div>
                                <div style="background: var(--secondary-2)">۲</div>
                                <div style="background: var(--secondary-3)">۳</div>
                                <div style="background: var(--secondary-5)">۵</div>
                                <div style="background: var(--secondary-7)">۷</div>
                                <div style="background: var(--secondary-10)">۱۰</div>
                                <div style="background: var(--secondary-15)">۱۵</div>
                                <div style="background: var(--secondary-20)">۲۰</div>
                                <div style="background: var(--secondary-30)">۳۰</div>
                                <div style="background: var(--secondary-40)">۴۰</div>
                                <div style="background: var(--secondary-50)">۵۰</div>
                                <div style="background: var(--secondary-60)">۶۰</div>
                                <div style="background: var(--secondary-70)">۷۰</div>
                                <div style="background: var(--secondary-85)">۸۵</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="design-system-banner w-100 shadow border-radius-0">
                            <div class="banner" style="background: var(--success)">
                                Success
                            </div>
                            <div class="footer">
                                <div style="background: var(--success-1)">۱</div>
                                <div style="background: var(--success-2)">۲</div>
                                <div style="background: var(--success-3)">۳</div>
                                <div style="background: var(--success-5)">۵</div>
                                <div style="background: var(--success-7)">۷</div>
                                <div style="background: var(--success-10)">۱۰</div>
                                <div style="background: var(--success-15)">۱۵</div>
                                <div style="background: var(--success-20)">۲۰</div>
                                <div style="background: var(--success-30)">۳۰</div>
                                <div style="background: var(--success-40)">۴۰</div>
                                <div style="background: var(--success-50)">۵۰</div>
                                <div style="background: var(--success-60)">۶۰</div>
                                <div style="background: var(--success-70)">۷۰</div>
                                <div style="background: var(--success-85)">۸۵</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="design-system-banner w-100 shadow border-radius-0">
                            <div class="banner" style="background: var(--warning)">
                                Warning
                            </div>
                            <div class="footer">
                                <div style="background: var(--warning-1)">۱</div>
                                <div style="background: var(--warning-2)">۲</div>
                                <div style="background: var(--warning-3)">۳</div>
                                <div style="background: var(--warning-5)">۵</div>
                                <div style="background: var(--warning-7)">۷</div>
                                <div style="background: var(--warning-10)">۱۰</div>
                                <div style="background: var(--warning-15)">۱۵</div>
                                <div style="background: var(--warning-20)">۲۰</div>
                                <div style="background: var(--warning-30)">۳۰</div>
                                <div style="background: var(--warning-40)">۴۰</div>
                                <div style="background: var(--warning-50)">۵۰</div>
                                <div style="background: var(--warning-60)">۶۰</div>
                                <div style="background: var(--warning-70)">۷۰</div>
                                <div style="background: var(--warning-85)">۸۵</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="design-system-banner w-100 shadow border-radius-0">
                            <div class="banner" style="background: var(--danger)">
                                Danger
                            </div>
                            <div class="footer">
                                <div style="background: var(--danger-1)">۱</div>
                                <div style="background: var(--danger-2)">۲</div>
                                <div style="background: var(--danger-3)">۳</div>
                                <div style="background: var(--danger-5)">۵</div>
                                <div style="background: var(--danger-7)">۷</div>
                                <div style="background: var(--danger-10)">۱۰</div>
                                <div style="background: var(--danger-15)">۱۵</div>
                                <div style="background: var(--danger-20)">۲۰</div>
                                <div style="background: var(--danger-30)">۳۰</div>
                                <div style="background: var(--danger-40)">۴۰</div>
                                <div style="background: var(--danger-50)">۵۰</div>
                                <div style="background: var(--danger-60)">۶۰</div>
                                <div style="background: var(--danger-70)">۷۰</div>
                                <div style="background: var(--danger-85)">۸۵</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="list-row-simple mx-0 sticky-top" style="top: calc(var(--base-gutter) * 1.5)">
                    <div class="row gap-2">
                        <div class="col-lg-4">
                            <button class="btn-primary w-100">primary</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-secondary w-100">secondary</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-success w-100">success</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-warning w-100">warning</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-danger w-100">danger</button>
                        </div>
                    </div>
                    <div class="row gap-2 mt-5">
                        <div class="col-lg-4">
                            <button class="btn-outline-primary w-100">primary</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-outline-secondary w-100">secondary</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-outline-success w-100">success</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-outline-warning w-100">warning</button>
                        </div>
                        <div class="col-lg-4">
                            <button class="btn-outline-danger w-100">danger</button>
                        </div>
                    </div>
                    <div class="row gap-2 mt-5">
                        <div class="col-12">
                            <div class="input">
                                <input type="text" name="title" value="">
                                <label>عنوان محصول</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <label>بازه سنی</label>
                                <select name="" id="">
                                    <option value="">انتخاب کنید ...</option>
                                    <option value="all">همه</option>
                                    <option value="kids">کودکان</option>
                                    <option value="Adult">بزرگسالان</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div id="pdp-952600" class="pdp-default" style="position: relative;width: fit-content;z-index: 0"><div class=""><ul class="monthSelect" style="margin-top: 40px; height: 300px; font-size: 14px; display: none;"><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">فروردین</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">اردیبهشت</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">خرداد</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">تیر</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">مرداد</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">شهریور</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">مهر</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">آبان</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">آذر</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">دی</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;">بهمن</li><li style="height:71.75px;line-height:71.75px; width:89.33333333333333px;width:89.33333333333333px\9;" class="selected">اسفند</li></ul><ul class="yearSelect" style="margin-top: 40px; height: 300px; font-size: 14px; display: none;"><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1394">۱۳۹۴</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1395">۱۳۹۵</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1396">۱۳۹۶</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1397">۱۳۹۷</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1398">۱۳۹۸</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1399">۱۳۹۹</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1400">۱۴۰۰</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" class="selected" value="1401">۱۴۰۱</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1402">۱۴۰۲</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1403">۱۴۰۳</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1404">۱۴۰۴</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1405">۱۴۰۵</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1406">۱۴۰۶</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1407">۱۴۰۷</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1408">۱۴۰۸</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1409">۱۴۰۹</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1410">۱۴۱۰</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1411">۱۴۱۱</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1412">۱۴۱۲</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1413">۱۴۱۳</li><li style="height:48.333333333333336px;line-height:48.333333333333336px; width:84.66666666666667px;width:84.33333333333333px\9;" value="1414">۱۴۱۴</li></ul></div><div class="pdp-header" style="height:40px;line-height:40px; font-size:20px;"><div class="nextArrow" title="ماه بعد">►</div><div class="monthYear"><span>اسفند</span><span>&nbsp;&nbsp;</span><span>۱۴۰۱</span></div><div class="prevArrow" title="ماه قبل">◄</div></div><div class="dows"><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">ش</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">ی</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">د</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">س</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">چ</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">پ</div><div class="dow cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">ج</div></div><div class="days"><div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/1" data-gdate="2023/2/20">۱</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/2" data-gdate="2023/2/21">۲</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/3" data-gdate="2023/2/22">۳</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/4" data-gdate="2023/2/23">۴</div><div class="day cell friday   " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/5" data-gdate="2023/2/24">۵</div></div><div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/6" data-gdate="2023/2/25">۶</div><div class="day cell  today selday " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/7" data-gdate="2023/2/26">۷</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/8" data-gdate="2023/2/27">۸</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/9" data-gdate="2023/2/28">۹</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/10" data-gdate="2023/3/1">۱۰</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/11" data-gdate="2023/3/2">۱۱</div><div class="day cell friday   " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/12" data-gdate="2023/3/3">۱۲</div></div><div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/13" data-gdate="2023/3/4">۱۳</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/14" data-gdate="2023/3/5">۱۴</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/15" data-gdate="2023/3/6">۱۵</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/16" data-gdate="2023/3/7">۱۶</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/17" data-gdate="2023/3/8">۱۷</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/18" data-gdate="2023/3/9">۱۸</div><div class="day cell friday   " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/19" data-gdate="2023/3/10">۱۹</div></div><div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/20" data-gdate="2023/3/11">۲۰</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/21" data-gdate="2023/3/12">۲۱</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/22" data-gdate="2023/3/13">۲۲</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/23" data-gdate="2023/3/14">۲۳</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/24" data-gdate="2023/3/15">۲۴</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/25" data-gdate="2023/3/16">۲۵</div><div class="day cell friday   " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/26" data-gdate="2023/3/17">۲۶</div></div><div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/27" data-gdate="2023/3/18">۲۷</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/28" data-gdate="2023/3/19">۲۸</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/29" data-gdate="2023/3/20">۲۹</div><div class="day cell    " style="width:40px;height:40px;line-height:40px; font-size:16px; " data-jdate="1401/12/30" data-gdate="2023/3/21">۳۰</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div></div><div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div><div class="nul cell " style="width:40px;height:40px;line-height:40px; font-size:16px; ">&nbsp;</div></div></div><div class="pdp-footer" style="height:40px;line-height:40px; font-size:16px;"><a class="goToday" data-jdate="1401/12/7/1" data-gdate="Sun Feb 26 2023 05:10:07 GMT+0330 (Iran Standard Time)" href="javascript:;">هم اکنون</a></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="header p-0 card-info">
                <div class="item active">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">ویرایش</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <form class="row flex-column ajax-form" data-jsc="ajax-form" method="post" action="" data-after-success="refresh">
                    <div class="col">
                        <div class="line-separator first">رنگ‌های پایه</div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label>primary</label>
                            <input type="color" class="min-w-fit" style="max-width: 46px" value="#2978a0">
                            <input type="text" class="color" name="primary" value="#2978a0">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label>secondary</label>
                            <input type="color" class="min-w-fit" style="max-width: 46px" value="#253031">
                            <input type="text" class="color" name="secondary" value="#253031">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label>success</label>
                            <input type="color" class="min-w-fit" style="max-width: 46px" value="#315659">
                            <input type="text" class="color" name="success" value="#315659">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label>warning</label>
                            <input type="color" class="min-w-fit" style="max-width: 46px" value="#bcab79">
                            <input type="text" class="color" name="warning" value="#bcab79">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label>danger</label>
                            <input type="color" class="min-w-fit" style="max-width: 46px" value="#bc7979">
                            <input type="text" class="color" name="danger" value="#bc7979">
                        </div>
                    </div>
                    <div class="col">
                        <div class="line-separator">تنظیمات ظاهری</div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">base background</label>
                            <select name="--base-bg" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--base-bg);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">base color</label>
                            <select name="--base-color" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--base-color);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">stickybar background</label>
                            <select name="--stickybar-bg" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--stickybar-bg);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">stickybar item color</label>
                            <select name="--stickybar-item-color" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--stickybar-item-color);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">stickybar item color hover</label>
                            <select name="--stickybar-item-color-hover" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--stickybar-item-color-hover);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">stickybar item bg hover</label>
                            <select name="--stickybar-item-bg-hover" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--stickybar-item-bg-hover);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar background</label>
                            <select name="--sidebar-bg" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-bg);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion label color</label>
                            <select name="--sidebar-accordion-label-color" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-accordion-label-color);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion label color hover</label>
                            <select name="--sidebar-accordion-label-color-hover" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-accordion-label-color-hover);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion links color</label>
                            <select name="--sidebar-accordion-links-color" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-accordion-links-color);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion links radius</label>
                            <input name="--sidebar-accordion-links-radius" type="text" placeholder="20px" value="20px">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion links bg hover</label>
                            <select name="--sidebar-accordion-links-bg-hover" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-accordion-links-bg-hover);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">sidebar accordion links hover icon color</label>
                            <select name="--sidebar-accordion-links-hover-icon-color" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--sidebar-accordion-links-hover-icon-color);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">section background</label>
                            <select name="--section-bg" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--section-bg);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">auth background</label>
                            <select name="--auth-bg" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--auth-bg);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">auth background over</label>
                            <select name="--auth-bg-over" id="" class="max-w-fit">
                                <option value="--primary">primary</option>
                                <option value="--primary-85">primary-85</option>
                                <option value="--primary-70">primary-70</option>
                                <option value="--primary-60">primary-60</option>
                                <option value="--primary-50">primary-50</option>
                                <option value="--primary-40">primary-40</option>
                                <option value="--primary-30">primary-30</option>
                                <option value="--primary-20">primary-20</option>
                                <option value="--primary-15">primary-15</option>
                                <option value="--primary-10">primary-10</option>
                                <option value="--primary-7">primary-7</option>
                                <option value="--primary-5">primary-5</option>
                                <option value="--primary-3">primary-3</option>
                                <option value="--primary-2">primary-2</option>
                                <option value="--primary-1">primary-1</option>
                                <option value="">secondary</option>
                                <option value="--secondary-85">secondary-85</option>
                                <option value="--secondary-70">secondary-70</option>
                                <option value="--secondary-60">secondary-60</option>
                                <option value="--secondary-50">secondary-50</option>
                                <option value="--secondary-40">secondary-40</option>
                                <option value="--secondary-30">secondary-30</option>
                                <option value="--secondary-20">secondary-20</option>
                                <option value="--secondary-15">secondary-15</option>
                                <option value="--secondary-10">secondary-10</option>
                                <option value="--secondary-7">secondary-7</option>
                                <option value="--secondary-5">secondary-5</option>
                                <option value="--secondary-3">secondary-3</option>
                                <option value="--secondary-2">secondary-2</option>
                                <option value="--secondary-1">secondary-1</option>
                                <option value="">success</option>
                                <option value="--success-85">success-85</option>
                                <option value="--success-70">success-70</option>
                                <option value="--success-60">success-60</option>
                                <option value="--success-50">success-50</option>
                                <option value="--success-40">success-40</option>
                                <option value="--success-30">success-30</option>
                                <option value="--success-20">success-20</option>
                                <option value="--success-15">success-15</option>
                                <option value="--success-10">success-10</option>
                                <option value="--success-7">success-7</option>
                                <option value="--success-5">success-5</option>
                                <option value="--success-3">success-3</option>
                                <option value="--success-2">success-2</option>
                                <option value="--success-1">success-1</option>
                                <option value="">warning</option>
                                <option value="--warning-85">warning-85</option>
                                <option value="--warning-70">warning-70</option>
                                <option value="--warning-60">warning-60</option>
                                <option value="--warning-50">warning-50</option>
                                <option value="--warning-40">warning-40</option>
                                <option value="--warning-30">warning-30</option>
                                <option value="--warning-20">warning-20</option>
                                <option value="--warning-15">warning-15</option>
                                <option value="--warning-10">warning-10</option>
                                <option value="--warning-7">warning-7</option>
                                <option value="--warning-5">warning-5</option>
                                <option value="--warning-3">warning-3</option>
                                <option value="--warning-2">warning-2</option>
                                <option value="--warning-1">warning-1</option>
                                <option value="">danger</option>
                                <option value="--danger-85">danger-85</option>
                                <option value="--danger-70">danger-70</option>
                                <option value="--danger-60">danger-60</option>
                                <option value="--danger-50">danger-50</option>
                                <option value="--danger-40">danger-40</option>
                                <option value="--danger-30">danger-30</option>
                                <option value="--danger-20">danger-20</option>
                                <option value="--danger-15">danger-15</option>
                                <option value="--danger-10">danger-10</option>
                                <option value="--danger-7">danger-7</option>
                                <option value="--danger-5">danger-5</option>
                                <option value="--danger-3">danger-3</option>
                                <option value="--danger-2">danger-2</option>
                                <option value="--danger-1">danger-1</option>
                            </select>
                            <label style="background: var(--auth-bg-over);flex-grow: 1;"></label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">base radius & gutter</label>
                            <input name="--base-gutter" type="text" placeholder="1rem" value="1rem">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">btn radius</label>
                            <input name="--btn-radius" type="text" placeholder="4px" value="4px">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-group ltr">
                            <label class="w-50">input radius</label>
                            <input name="--input-radius" type="text" placeholder="4px" value="4px">
                        </div>
                    </div>
                    <div class="col">
                        <button type="submit" class="btn-primary px-5 float-start mt-4">ذخیره</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    <script>
        var r = document.querySelector(':root'),
            rs = getComputedStyle(r);

        $(document).on('change', '.min-w-fit', function () {
            let _this = $(this),
                color = _this.val()
            _this.parent().find('input[type=text]').val(color).trigger('change')
        });

        $(document).on('change', 'input.color', function () {
            let _this = $(this)

            r.style.setProperty('--'+_this.attr('name'), $(this).val());
            r.style.setProperty('--'+_this.attr('name')+'-85', '#{mix('+$(this).val()+', white, 85%)}');
            r.style.setProperty('--'+_this.attr('name')+'-70', '#{mix('+$(this).val()+', white, 70%)}');
            r.style.setProperty('--'+_this.attr('name')+'-60', '#{mix('+$(this).val()+', white, 60%)}');
            r.style.setProperty('--'+_this.attr('name')+'-50', '#{mix('+$(this).val()+', white, 50%)}');
            r.style.setProperty('--'+_this.attr('name')+'-40', '#{mix('+$(this).val()+', white, 40%)}');
            r.style.setProperty('--'+_this.attr('name')+'-30', '#{mix('+$(this).val()+', white, 30%)}');
            r.style.setProperty('--'+_this.attr('name')+'-20', '#{mix('+$(this).val()+', white, 20%)}');
            r.style.setProperty('--'+_this.attr('name')+'-15', '#{mix('+$(this).val()+', white, 15%)}');
            r.style.setProperty('--'+_this.attr('name')+'-10', '#{mix('+$(this).val()+', white, 10%)}');
            r.style.setProperty('--'+_this.attr('name')+'-7', '#{mix('+$(this).val()+', white, 7%)}');
            r.style.setProperty('--'+_this.attr('name')+'-5', '#{mix('+$(this).val()+', white, 5%)}');
            r.style.setProperty('--'+_this.attr('name')+'-3', '#{mix('+$(this).val()+', white, 3%)}');
            r.style.setProperty('--'+_this.attr('name')+'-2', '#{mix('+$(this).val()+', white, 2%)}');
            r.style.setProperty('--'+_this.attr('name')+'-1', '#{mix('+$(this).val()+', white, 1%)}');
        });

    </script>
@endsection
