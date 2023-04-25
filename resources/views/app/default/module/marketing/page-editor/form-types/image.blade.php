<div class="col-12">
    <label class="btn w-100 position-relative">
        <i class="si-paperclip-r"></i> تصویر
        <input type="file" name="image" class="d-none">
    </label>
    <span class="fs-13 d-block ltr text-secondary-70">{{ isset($metadata->meta_value->image) ? \Illuminate\Support\Facades\Storage::url($metadata->meta_value->image) : '' }}</span>
</div>
<div class="col-md-6 col-12">
    <div class="input-group ltr">
        <input type="text" name="classes" value="{{ $metadata->meta_value->classes ?? '' }}">
        <label>کلاس های css</label>
    </div>
</div>
<div class="col-md-6 col-12">
    <div class="input-group">
        <label style="min-width: auto">متن جایگزین (alt)</label>
        <input type="text" name="alt" value="{{ $metadata->meta_value->alt ?? '' }}">
    </div>
</div>
