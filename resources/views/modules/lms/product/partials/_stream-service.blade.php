<div class="col-xl-12">
    <div class="input-group">
        <label data-tooltip="محل آپلود ویدیوها">محل آپلود ویدیوها:</label>
        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip=""><i class="icon {{ $icon }}" style=""></i>{{ $title }}</label>
            <input class="hide" type="radio" name="use_streaming" value="true" {{ $productTransformer['streaming_service_config']['true_stream_service'] ? 'checked' : '' }}>
        </div>

        <div class="card-checked no-after" data-tooltip="">
            <label data-tooltip="">هاست دانلود معمولی (با امکان دانلود)<i class="icon" style=""></i></label>
            <input class="hide" type="radio" name="use_streaming" value="false" {{ ($productTransformer['streaming_service_config']['false_stream_service']) ? 'checked' : '' }}>
        </div>

    </div>
</div>
