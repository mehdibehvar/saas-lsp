<h4 class="mb-3">ساعات توزیع</h4>
<div class="row">
    <div class="col-12">
        <div class="row text-secondary-70">
            <div class="col-lg-2"></div>
            <div class="col-lg-2">روز</div>
            <div class="col-lg-2">ساعت شروع</div>
            <div class="col-lg-2"></div>
            <div class="col-lg-2">ساعت پایان</div>
            <div class="col-lg-2"></div>
        </div>
    </div>
    <div class="col-12">
        @foreach($days as $day)
            <div class="row align-items-center mb-3">
                <div class="col-lg-2"></div>
                <div class="col-lg-2">
                    <input type="checkbox" name="distribution_plan[hours][{{ $day['en'] }}][status]"
                           id="{{ $day['en'] }}" value="1" {{ $day['status'] ? 'checked' : '' }}>
                    <label for="{{ $day['en'] }}">{{ $day['fa'] }}</label>
                </div>
                <div class="col-lg-2">
                    <input type="number" name="distribution_plan[hours][{{ $day['en'] }}][start]"
                           value="{{ $day['start'] }}">
                </div>
                <div class="col-lg-2 text-center">...</div>
                <div class="col-lg-2">
                    <input type="number" name="distribution_plan[hours][{{ $day['en'] }}][end]"
                           value="{{ $day['end'] }}">
                </div>
                <div class="col-lg-2"></div>
            </div>
        @endforeach
    </div>
</div>
