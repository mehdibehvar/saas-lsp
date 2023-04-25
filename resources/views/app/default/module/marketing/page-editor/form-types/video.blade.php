<div class="col-12">
    <label class="btn w-100 position-relative">
        <i class="si-paperclip-r"></i> ویدئو
        <input type="file" name="video" class="d-none">
    </label>
    <span class="fs-13 d-block ltr text-secondary-50">{{ isset($metadata->meta_value->video) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->video) : '' }}</span>
</div>
<div class="col-md-6 col-12">
    <div class="input-group">
        <label>عرض</label>
        <input type="number" name="width" value="{{ $metadata->meta_value->width ?? '' }}">
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group">
        <label>ارتفاع</label>
        <input type="number" name="height" value="{{ $metadata->meta_value->height ?? '' }}">
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group ltr">
        <input type="text" name="classes" value="{{ $metadata->meta_value->classes ?? '' }}">
        <label>کلاس های css</label>
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group ltr">
        <input type="text" name="type" value="{{ $metadata->meta_value->type ?? '' }}">
        <label>نوع ویدئو</label>
    </div>
</div>
