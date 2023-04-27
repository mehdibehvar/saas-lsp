<div class="col-12">
    <label class="btn w-100 position-relative">
        <i class="si-paperclip-r"></i> ویدئو
        <input type="file" name="video" class="d-none">
    </label>
    @if(($src = isset($metadata->meta_value->video) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->video) : ($video_src ?? null)))
        <span class="fs-13 d-block ltr text-secondary-50">{{ $src }}</span>
    @endif
</div>
<div class="col-md-6 col-12">
    <div class="input-group">
        <label>عرض</label>
        <input type="text" name="width" value="{{ $metadata->meta_value->width ?? ($video_width ?? '') }}">
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group">
        <label>ارتفاع</label>
        <input type="text" name="height" value="{{ $metadata->meta_value->height ?? ($video_height ?? '') }}">
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group ltr">
        <input type="text" name="classes" value="{{ $metadata->meta_value->classes ?? ($video_classes ?? '') }}">
        <label>کلاس های css</label>
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group ltr">
        <input type="text" name="type" value="{{ $metadata->meta_value->type ?? ($video_type ?? '') }}">
        <label>نوع ویدئو</label>
    </div>
</div>
