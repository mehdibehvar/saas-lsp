<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-9">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="input-group">
                        <label>قابل تبدیل</label>
                        <select name="convert_conditions[can_convert]" id="can_convert">
                            <option
                                value="0" {{ old('is_buyable') == 0 || (! isset($gamificationUnit) || ! $gamificationUnit->canConvert())  ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->canConvert() == 1)  ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p>قابل تبدیل به :</p>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">پول نقد</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->convert_conditions['types']) && in_array('cash', $gamificationUnit->convert_conditions['types']) ? 'checked' : '' }}
                                       type="checkbox" name="convert_conditions[types][]" value="cash">
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">badge</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->convert_conditions['types']) && in_array('badge', $gamificationUnit->convert_conditions['types']) ? 'checked' : '' }}
                                       type="checkbox" name="convert_conditions[types][]" value="badge">
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">دوره</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->convert_conditions['types']) && in_array('course', $gamificationUnit->convert_conditions['types']) ? 'checked' : '' }}
                                       type="checkbox" name="convert_conditions[types][]" value="course">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="convert_conditions[min]" value="{{ $gamificationUnit->convert_conditions['min'] ?? '' }}">
                        <label>حداقل مقدار قابل تبدیل</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="convert_conditions[max]" value="{{ $gamificationUnit->convert_conditions['max'] ?? '' }}">
                        <label>حداکثر مقدار قابل تبدیل</label>
                    </div>
                </div>
                <div class="col-4">
                    <button type="submit" class="btn-primary w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</div>
