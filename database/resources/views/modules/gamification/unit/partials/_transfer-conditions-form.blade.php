<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="input-group">
                        <label>قابل انتقال</label>
                        <select name="transfer_conditions[can_transfer]" id="can_transfer">
                            <option
                                value="0" {{ old('is_buyable') == 0 || (! isset($unit) || ! $unit->canTransfer())  ? 'selected' : '' }}>
                                خیر
                            </option>
                            <option
                                value="1" {{ old('is_buyable') == 1 || (isset($unit) && $unit->canTransfer() == 1)  ? 'selected' : '' }}>
                                بله
                            </option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input-group">
                        <label>محدودیت انتقال روزانه</label>
                        <input type="text" name="transfer_conditions[daily_limit]" value="{{ $unit->transfer_conditions['daily_limit'] ?? '' }}">
                    </div>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>در دسترس چه کاربرانی باشد؟</label>
                        <select name="transfer_conditions[positions][]" multiple
                                class="access_for select2-standard"
                                data-ajax_url="{{ route('hr.position.getForSelect') }}">
                            @isset($unit)
                                @foreach($unit->getTransferConditionsPositions() as $position)
                                    <option value="{{ $position['name_en'] }}" selected="selected">{{ $position['name_fa'] }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
{{--                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="transfer_conditions[min]" value="{{ $unit->transfer_conditions['min'] ?? '' }}">
                        <label>حداقل مقدار قابل انتقال</label>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="input">
                        <input type="text" name="transfer_conditions[max]" value="{{ $unit->transfer_conditions['max'] ?? '' }}">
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
