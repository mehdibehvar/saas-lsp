<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">تاپیک‌های پشتیبانی</span>
        </div>
        <div class="tab item ms-auto">
            <span class="title">آمار</span>
        </div>
        <div class="tab ps-2 d-none d-md-flex">
            <span class="title text-secondary-50 fw-400">۲۲۵ فروش تا امروز</span>
        </div>
        @relativeInclude('partials._widget-filter', ['inputName'=>'filterG'])
    </div>
    <div class="padding-x tab-content active">
        <div class="col-12 pt-4">
            <p class="justify-content-center t-text w-100 mb-4 text-secondary-50 d-md-none">
                ۲۲۵ فروش تا امروز
            </p>
            <div id="support_thread_statistics"></div>
        </div>
    </div>
    <div class="tab-content padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                <tr>
                    <th class="text-end">کاربر</th>
                    <th>فروش</th>
                    <th>نرخ تبدیل</th>
                    <th>پیگیری</th>
                    <th>تسک</th>
                    <th>موفق</th>
                    <th>ناموفق</th>
                    <th>باز</th>
                    <th>میانگین فروش</th>
                    <th>میانگین پیگیری</th>
                    <th class="text-start">میانگین زمان تبدیل</th>
                </tr>
                </thead>
                <tbody>
                @for($i=0;$i<=5;$i++)
                    <tr>
                        <td class="text-end">{{ FAKER('full_name') }}</td>
                        <td>{{ FAKER('price') }}</td>
                        <td>{{ to_persian(rand(1,100) / 10).'٪' }}</td>
                        <td>{{ to_persian(rand(1,1000)) }}</td>
                        <td>{{ to_persian(rand(1,500)) }}</td>
                        <td>{{ to_persian(rand(1,100)) }}</td>
                        <td>{{ to_persian(rand(1,500)) }}</td>
                        <td>{{ to_persian(0) }}</td>
                        <td>{{ FAKER('price') }}</td>
                        <td>{{ to_persian(rand(1,100) / 10) }}</td>
                        <td class="text-start">{{ to_persian(rand(1,1000) / 10).' ساعت' }}</td>
                    </tr>
                @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
@push('scripts')
<script src="{{ Vite::asset('resources/assets/js/charts/support-thread-statistics.js') }}" type="module"></script>
@endpush
