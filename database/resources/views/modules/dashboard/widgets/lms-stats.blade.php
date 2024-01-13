<section data-jsc="tabs">
    <div class="header card-info p-0 overflow-inherit">
        <a class="item active">
            <div class="text">
                <span class="title">ثبت نام سیستم آموزشی ویدیویی</span>
            </div>
        </a>
        <a class="item">
            <div class="text">
                <span class="title">ثبت نام سیستم آموزشی هاروارد</span>
            </div>
        </a>
        @relativeInclude('partials._widget-filter', ['inputName'=>'filterD'])
    </div>
    <div class="padding tab-content active">
        <div class="col-12">
            <div id="system_registration_statistics"></div>
        </div>
    </div>
    <div class="padding tab-content">
        <div class="col-12">
            <div id="system_registration_statistics_harvard"></div>
        </div>
    </div>
</section>

@push('scripts')
<script src="{{ Vite::asset('resources/assets/js/charts/system-registration-charts.js') }}" type="module"></script>
@endpush
