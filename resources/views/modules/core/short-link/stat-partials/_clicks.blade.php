
<div class="card shadow p-0">
    <div class="header bg-transparent text-secondary fw-700 t-title py-2 border-bottom border-light">
        کلیک‌های ۳۰ روز اخیر
    </div>
    <div id="chart-small" data-json="{{ @json_encode($stats) }}"></div>
</div>

@relativeInclude('_apexcharts-scripts')
