<section class="transparent" id="widget__crm-myPursuit-statistics">
    <div class="row g-0">
        <div class="col-12  h-100">
            <section data-jsc="tabs">
                <div class="header p-0 card-info  sticky-header">
                    <div class="tab item active">
                        <span class="title">پیگیری های روزانه</span>
                    </div>
                    <div class="tab item">
                        <span class="title">فعالیت زمانی</span>
                    </div>
                    <div class="tab item">
                        <span class="title">عملکرد من</span>
                    </div>
                    <div class="me-auto">
                        @include('components.filter', ['inputName'=>'widget__crm-myPursuit-statistics'])
                    </div>
                </div>
                <div class="padding tab-content active">
                    <div id="chart_widget__crm_myPursuit_statistics" class="padding-top"></div>
                </div>
                <div class="tab-content">
                    <div id="chart_widget__crm_time_activity" class="padding-top"></div>
                </div>
                <div class="tab-content">
                    <div class="table-responsive">
                        <table class="text-center hover-focus header-md">
                            <thead>
                            <tr>
                                <td style="width: 130px">تسک ها</td>
                                <td style="width: 130px">تسک های باز</td>
                                <td style="width: 130px">تسک های موفق</td>
                                <td style="width: 130px">بسته شده</td>
                            </tr>
                            </thead>
                            <tbody>
                             <tr>
                                <td style="width: 130px">{{ to_persian(rand(50,400)) }}</td>
                                <td style="width: 130px"> {{ to_persian(rand(10,100)) }}</td>
                                <td style="width: 130px"> {{ to_persian(rand(50,200)) }}</td>
                                <td style="width: 130px"> {{ to_persian(rand(50,200)) }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</section>

