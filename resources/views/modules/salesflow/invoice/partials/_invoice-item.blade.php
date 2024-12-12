<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <x-user-info :user="auth()->user()"></x-user-info>
                <div class="separator"></div>
                <div class="list-col">
                    <span class="subtitle">۴,۱۴۰,۰۰۰ تومان</span>
                    <small class="title">متخصص سئو 2024</small>
                </div>
                <div class="list-col {{--sm--}}">
                    <small class="subtitle">seo:google</small>
                    <small class="title">۱۱ آذر ۱۴۰۳</small>
                </div>
                {{--@if($enrollment->creator)
                    <div class="list-col sm">
                        <small class="subtitle">ایجاد کننده</small>
                        <small class="title">{{ $enrollment->creator->display_name }}</small>
                    </div>
                @endif--}}
            </div>
            <label class="ms-4 d-none d-sm-flex" data-tooltip="فعال/غیرفعال">
                <form action="{{ safe_route('lms.enrollment.toggle-active', 1)}}"
                      data-jsc="ajax-form-onChange" method="post">
                    @method('put')
                    @csrf
                    <input type="checkbox" class="switch success" name="is_active" checked>
                </form>
            </label>
            @include('Component::progress-circle', [
                'class' => 'd-none d-sm-flex',
                'percent' => 35
            ])
            <a href=""
               class="row-icon btn-circle sm si-user-arrow-right d-none d-md-flex"
               data-tooltip="ورود به اکانت علی خسروی"></a>
            <a href="" target="_blank"
               class="row-icon btn-circle sm si-activity d-none d-md-flex" data-tooltip="گزارش عملکرد"></a>
            <span class="row-icon btn-circle sm si-shopping-bag d-none d-md-flex"
                  data-jsc="footer.info" data-tooltip="خریدها">
            <span class="badge">۲۳</span>
        </span>
            <div class="dropdown left border-radius-50">
                <button class="row-icon btn-circle sm si-info"></button>
                <div class="menu">
                    <div class="sm d-sm-none pb-0">
                        @include('Component::progress-circle', ['size'=>'xs','margin'=>'','percent' => 23])
                        میزان پیشرفت
                    </div>
                    <form class="sm d-sm-none" data-jsc="ajax-form-onChange" method="post"
                          action="">
                        @method('put')
                        @csrf
                        <input type="checkbox" class="switch success" name="is_active" checked>
                        فعال
                    </form>
                    <div class="separator d-sm-none"></div>
                    <a href="" class="sm">
                        <i class="si-user-arrow-right sm"></i>
                        ورود به اکانت
                    </a>
                    <a href="" class="sm">
                        <i class="si-activity sm"></i>
                        گزارش عملکرد
                    </a>
                    <a href="#" class="sm" data-jsc="footer.info">
                        <i class="si-shopping-bag sm"></i>
                        خریدها
                    </a>
                    <a href="#" class="sm" data-jsc="footer.collapse-content">
                        <i class="si-edit-3 sm"></i>
                        ویرایش
                    </a>
                </div>
            </div>
        </div>
        <div class="footer info">
            <div class="card-inline">
                <table class="text-center">
                    <thead>
                    <tr>
                        <th class="text-end">قیمت دوره</th>
                        <th>تاریخ اتمام پشتیبانی</th>
                        <th>تاریخ انقضا</th>
                    </tr>
                    </thead>
                    <tbody class="b-0">
                    <tr>
                        <td class="text-end">۴,۱۴۰,۰۰۰ تومان</td>
                    </tr>
                    </tbody>
                </table>
                <table class="text-center">
                    <caption>خریدها:</caption>
                    <thead>
                    <tr>
                        <th class="text-end">عنوان</th>
                        <th>نوع محصول</th>
                        <th>مبلغ</th>
                        <th>تاریخ</th>
                        {{--                                <th class="text-start">تغیر وضعیت</th>--}}
                    </tr>
                    </thead>
                    <tbody class="b-0">
                        <tr>
                            <td class="text-end">متخصص سئو 2024	</td>
                            <td>محصول</td>
                            <td>۴,۱۴۰,۰۰۰ تومان</td>
                            <td>۱۱ آذر ۱۴۰۳
                            </td>
                            {{--                                    <td class="text-start text-success">--}}
                            {{--                                        <i class="si-check-circle icon"></i>--}}
                            {{--                                    </td>--}}
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
