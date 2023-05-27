<div class="col-12">
    <label class="page-editor-btn light w-100 position-relative">
        <i class="page-editor-icon-paperclip"></i> تصویر
        <input type="file" name="image" class="d-none">
    </label>
    @if(($src = isset($metadata->meta_value->image) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->image) : ($image_src ?? null)))
        <a href="{{ $src }}" target="_blank" class="fs-13 d-block ltr text-secondary-70">{{ $src }}</a>
    @endif
</div>
<div class="col-12">
    <div class="input-group">
        <label>کلاس های css</label>
        <input type="text" name="classes" class="ltr" value="{{ $metadata->meta_value->classes ?? ($image_classes ?? '') }}">
    </div>
</div>
<div class="col-12">
    <div class="input-group">
        <label style="min-width: auto">متن جایگزین (alt)</label>
        <input type="text" name="alt" value="{{ $metadata->meta_value->alt ?? ($image_alt ?? '') }}">
    </div>
</div>
