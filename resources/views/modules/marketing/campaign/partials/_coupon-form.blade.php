<div class="tab-content {{ $tab == 'coupon' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($campaign)
            <form enctype="multipart/form-data" method="post" data-after-success="refresh"
                  action="{{ $coupon ? safe_route('salesflow.coupon.update', $coupon->id) : safe_route('salesflow.coupon.store') }}"
                  data-jsc="ajax-form" class="row">
                @csrf
                <input type="hidden" name="type" value="{{ $defaultCouponType }}">
                <input type="hidden" name="expires_at" value="{{ $campaign->ends_at }}">
                <input type="hidden" name="owner_type" value="{{ $campaign->getMorphClass() }}">
                <input type="hidden" name="owner_id" value="{{ $campaign->id }}">
                <input type="hidden" name="backurl" value="{{ safe_route('marketing.campaign.edit', ['campaign' => $campaign->id, 'tab' => 'coupon']) }}">

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="input-group">
                        <label for="label">
                            <span>کدتخفیف</span>
                            <i class="si-refresh-cw-r me-auto reload-coupon-code" style="cursor: pointer"></i>
                        </label>
                        <input type="text" name="label" id="label" class="ltr"
                               value="{{ $coupon->label ?? $campaign->slug }}">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="input-group">
                        <label for="value">درصد تخفیف</label>
                        <input type="number" name="value" id="value" value="{{ $coupon->value ?? '' }}">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12">
                    <div class="input-group">
                        <label for="capacity">کل ظرفیت</label>
                        <input type="number" name="capacity" id="capacity" value="{{ $coupon->capacity ?? 1000 }}">
                    </div>
                </div>

                <div class="col-md-6 col-12">
                    <div class="input-group">
                        <label for="limit_per_user">ظرفیت برای هر کاربر</label>
                        <input type="number" name="limit_per_user" id="limit_per_user"
                               value="{{ $coupon->limit_per_user ?? 1 }}">
                    </div>
                </div>

                <div class="col-md-6 col-12">
                    <div class="input-group">
                        <label for="min_cart_price">حداقل مبلغ سفارش</label>
                        <input type="number" name="min_cart_price" id="min_cart_price"
                               value="{{ $coupon->min_cart_price ?? 0 }}">
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label for="applicable_products">فقط برای این محصولات</label>
                        <select name="applicable_entities[]" multiple id="applicable_products"
                                class="select2-standard" data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                            @if(isset($coupon) && $couponEntities)
                                @foreach($couponEntities as $couponEntity)
                                    <option value="{{$couponEntity->entity->getMorphClass()}},{{$couponEntity->entity->id }},{{$couponEntity->id }}" selected>{{ $couponEntity->entity->title }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="col-12 mb-4">
                    <button type="submit" class="btn-primary px-4">ذخیره</button>
                </div>

            </form>
        @else
            <div class="alert bg-warning mb-4">در ابتدا باید اطلاعات کمپین را وارد کنید.</div>
        @endif
    </div>
</div>
