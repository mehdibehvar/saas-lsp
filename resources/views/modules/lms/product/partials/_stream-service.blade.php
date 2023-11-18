<div class="col-xl-12">
    <div class="input-group">
        <label data-tooltip="محل آپلود ویدیوها">محل آپلود ویدیوها:</label>
        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip=""><i class="icon {{ $icon }}" style=""></i>{{ $title }}</label>
            <input class="hide" type="radio" name="use_streaming" value="true" {{ $productTransformer['streaming_service_config']['check_if_use_streaming_and_streaming_service_is_set'] ? 'checked' : '' }}>
        </div>

        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip="">هاست دانلود معمولی (با امکان دانلود)<i class="icon" style=""></i></label>
            <input class="hide" type="radio" name="use_streaming" value="false" {{ ($productTransformer['streaming_service_config']['check_if_use_streaming_and_service_streaming_is_not_set']) ? 'checked' : '' }}>
        </div>

    </div>
</div>
