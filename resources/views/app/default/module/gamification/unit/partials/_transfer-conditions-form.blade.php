<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="input-group">
                        <label>قابل انتقال</label>
                        <select name="transfer_conditions[can_transfer]" id="can_transfer">
                            <option
                                value="0" {{ old('is_buyable') == 0 || (! isset($gamificationUnit) || ! $gamificationUnit->canTransfer())  ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($gamificationUnit) && $gamificationUnit->canTransfer() == 1)  ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="transfer_conditions[daily_limit]" value="{{ $gamificationUnit->transfer_conditions['daily_limit'] ?? '' }}">
                        <label>محدودیت انتقال روزانه</label>
                    </div>
                </div>
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span>قابل انتقال به :</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all" data-name="transfer_conditions">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">دانشجویان</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->transfer_conditions['roles']) && in_array('user', $gamificationUnit->transfer_conditions['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="transfer_conditions[roles][]" value="user">
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">مدرسین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->transfer_conditions['roles']) && in_array('teacher', $gamificationUnit->transfer_conditions['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="transfer_conditions[roles][]" value="teacher">
                            </div>
                        </div>
                        <div class="col-6 col-lg-3 col-sm-4">
                            <div class="card-checked">
                                <p class="text">مشاورین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->transfer_conditions['roles']) && in_array('mentor', $gamificationUnit->transfer_conditions['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="transfer_conditions[roles][]" value="mentor">
                            </div>
                        </div>
                    </div>
                </div>
{{--                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="transfer_conditions[min]" value="{{ $gamificationUnit->transfer_conditions['min'] ?? '' }}">
                        <label>حداقل مقدار قابل انتقال</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="transfer_conditions[max]" value="{{ $gamificationUnit->transfer_conditions['max'] ?? '' }}">
                        <label>حداکثر مقدار قابل انتقال</label>
                    </div>
                </div>--}}
                <div class="col-4">
                    <button type="submit" class="btn-primary w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</div>
