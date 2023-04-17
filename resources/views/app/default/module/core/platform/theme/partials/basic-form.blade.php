<div class="row">
    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $theme->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $theme->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label>مود تم</label>
            <select name="mode" id="mode" class="sm">
                @foreach(\App\Core\Platform\Enums\ThemeMode::cases() as $mode)
                    <option value="{{ $mode->value }}"
                        {{ isset($theme) && $theme->mode == $mode ? 'selected' : '' }}>{{ $mode->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
