<div class="col-12">
    <label class="page-editor-btn light page-editor-w-100 page-editor-position-relative">
        <i class="page-editor-icon-paperclip"></i> ویدئو
        <input type="file" name="video" class="page-editor-d-none">
    </label>
    @if(($src = isset($metadata->meta_value->video) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->video) : ($video_src ?? null)))
        <span class="page-editor-btn transparent page-editor-mt-2 page-editor-w-100">{{ $src }}</span>
    @endif
</div>
<div class="col-md-6 col-12">
    <div class="page-editor-input-group">
        <label>عرض</label>
        <input type="text" name="width" value="{{ $metadata->meta_value->width ?? ($video_width ?? '') }}">
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="page-editor-input-group">
        <label>ارتفاع</label>
        <input type="text" name="height" value="{{ $metadata->meta_value->height ?? ($video_height ?? '') }}">
    </div>
</div>
<div class="col-12">
    <div class="page-editor-input-group">
        <label>کلاس های css</label>
        <input type="text" name="classes" class="page-editor-ltr" value="{{ $metadata->meta_value->classes ?? ($video_classes ?? '') }}">
    </div>
</div>
