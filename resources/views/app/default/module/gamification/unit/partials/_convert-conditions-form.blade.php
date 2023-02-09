<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="input-group">
                        <label>قابل تبدیل و برداشت توسط کاربر</label>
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
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="convert_conditions[daily_limit]" value="{{ $gamificationUnit->convert_conditions['daily_limit'] ?? '' }}">
                        <label>محدودیت برداشت روزانه</label>
                    </div>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span>قابل تبدیل به :</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all" data-name="convert_conditions">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        @foreach(\App\Modules\Gamification\Enums\Convertees::cases() as $case)
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked">
                                    <p class="text">{{ $case->toPersian() }}</p>
                                    <input class="hide"
                                           {{ isset($gamificationUnit->convert_conditions['types']) && in_array($case->value, $gamificationUnit->convert_conditions['types']) ? 'checked' : '' }}
                                           type="checkbox" name="convert_conditions[types][]" value="{{ $case->value }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
{{--                <div class="col-lg-6 col-12">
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
                </div>--}}
                <div class="col-4">
                    <button type="submit" class="btn-primary w-100">ذخیره</button>
                </div>
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </div>
    </div>
</div>
