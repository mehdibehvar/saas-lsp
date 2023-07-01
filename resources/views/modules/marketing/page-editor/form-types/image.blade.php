<div class="col-12">
    <label class="page-editor-btn light page-editor-w-100 page-editor-position-relative">
        <i class="page-editor-icon-paperclip"></i> تصویر
        <input type="file" name="image" class="page-editor-d-none">
    </label>
    @if(($src = isset($metadata->meta_value->image) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->image) : ($image_src ?? null)))
        <a href="{{ $src }}" target="_blank" class="page-editor-btn transparent page-editor-w-100 page-editor-mt-2">{{ $src }}</a>
    @endif
</div>
<div class="col-12">
    <div class="page-editor-input-group">
        <label>کلاس های css</label>
        <input type="text" name="classes" class="page-editor-ltr" value="{{ $metadata->meta_value->classes ?? ($image_classes ?? '') }}">
    </div>
</div>
<div class="col-12">
    <div class="page-editor-input-group">
        <label style="min-width: auto">متن جایگزین (alt)</label>
        <input type="text" name="alt" value="{{ $metadata->meta_value->alt ?? ($image_alt ?? '') }}">
    </div>
</div>
