<div class="tab-content active" id="basicForm">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $gift->title ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="input-group">
                        <label style="min-width:60px">نوع</label>
                        <select name="gift_type" id="gift_type" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#basicForm"
                                data-ajax='{"route":"{{ route('gamification.gift.updateForm', ['gift' => $gift->id ?? null]) }}","_token":"{{ csrf_token() }}"}'>
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Gift\Enums\GiftType::cases() as $case)
                                @php($type = $type ?? ($gift->gift_type->value ?? null) )
                                <option value="{{ $case->value }}"
                                    {{ old('gift_type') == $case->value || $type == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if(isset($inputs))
                    @foreach($inputs as $key => $input)
                        @if(! isset($input['input_type']))
                            @continue
                        @endif
                        <div class="{{ $key == \App\Modules\Gamification\Gift\Enums\GiftType::COUPON->value ? 'col-lg-3' : 'col-lg-4' }} col-sm-6 col-12">
                            @if($input['input_type'] == 'select')
                                <div class="input-group">
                                    <label for="{{ $input['name'] }}">{{ $input['label'] }}</label>
                                    <select name="gift_meta[{{ $input['name'] }}]" id="{{ $input['name'] }}">
                                        <option value="">انتخاب کنید</option>
                                        @foreach($input['choices'] as $value => $text)
                                            <option
                                                value="{{ $value }}" {{ isset($gift->gift_meta[$input['name']])
                                                                            && $gift->gift_meta[$input['name']] == $value ? 'selected' : '' }}>{{ $text }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <div class="input">
                                    <input type="{{ $input['input_type'] }}" name="gift_meta[{{ $input['name'] }}]"
                                           value="{{ $gift->gift_meta[$input['name']] ?? null }}">
                                    <label>{{ $input['label'] }}</label>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
                <div class="col-12"></div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>نوع دسترسی</label>
                        <select name="access_mode" id="access_mode">
                            <option value="">انتخاب کنید ...</option>
                            @foreach(\App\Modules\Gamification\Gift\Enums\GiftAccessMode::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ old('access_mode') == $case->value || (isset($gift) && $gift->access_mode == $case)  ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>سازمان</label>
                        <select name="organization_id" id="organization_id">
                            <option value="">انتخاب کنید ...</option>
                            @foreach($organizations as $id => $name)
                                <option value="{{ $id }}"
                                    {{ old('organization_id') == $id || (isset($gift) && $gift->organization_id == $id)  ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>ارزش هدیه به تومان</label>
                        <input type="number" name="price_value" value="{{ $gift->price_value ?? '' }}">
                    </div>
                </div>
                <div class="col-12">
                    <label for="description">توضیحات</label>
                    <textarea name="description" id="description" rows="2">{{ $gift->description ?? '' }}</textarea>
                </div>
                <div class="col-sm-8 col-12">
                    <label>
                        <input class="switch" type="checkbox" name="is_active" {{ isset($gift) && $gift->is_active ? 'checked' : '' }}>
                        وضعیت فعال / غیرفعال باشد
                    </label>
                </div>
                <div class="col-12 col-sm-4 col-md-2 me-auto">
                    <button type="submit" class="btn-primary w-100">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </div>
    </div>
</div>
