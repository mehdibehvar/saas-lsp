<div class="col-xl-12">
    <div class="input-group">
        <label data-tooltip="محل آپلود ویدیوها">محل آپلود ویدیوها:</label>
        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip="">{{ $title }}</label>
            <i class="icon" style=""></i>
            <input class="hide" type="radio" name="use_streaming" value="true" {{ ($product?->use_streaming || config('services.video_streaming.provider')) ? 'checked' : '' }}>
        </div>

        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip="">هاست دانلود معمولی (با امکان دانلود)</label>
            <i class="icon" style=""></i>
            <input class="hide" type="radio" name="use_streaming" value="false" {{ (!$product?->use_streaming && !config('services.video_streaming.provider')) ? 'checked' : '' }}>
        </div>

    </div>
</div>
