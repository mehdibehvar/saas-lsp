<form class="modal sm" id="modal-free-enrollment" data-after-success="refresh"
      action="{{ route('lms.enrollment.free') }}" method="POST" data-jsc="ajax-form">
    @csrf
    <div class="card position-relative">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن ثبت نامی جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="user_id" class="select2" id="users_list">
{{--                    @foreach($users as $user)--}}
{{--                        <option value="{{ $user->id }}">{{ $user->real_name }}</option>--}}
{{--                    @endforeach--}}
                </select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                <select name="product_id" class="select2">
                    <option></option>
                    @foreach($onSaleProductsAndChapter as $product)
                        @if($product instanceof \App\Modules\LMS\Product\Entities\Product)
                            <option value="{{ $product->id }}-product">{{'محصول: ' .  $product->title }}</option>
                        @else
                            @foreach($product as $item)
                                @if($item->type == \App\Modules\LMS\Product\Enums\ProductItemType::Chapter)
                                    <option value="{{ $item->id }}-product_item">{{ 'سرفصل: ' . $item->title }}</option>
                                @elseif($item->type != \App\Modules\LMS\Product\Enums\ProductItemType::Chapter)
                                    <option value="{{ $item->id }}-product_item">{{ 'جلسه: ' . $item->title }}</option>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <div class="input">
                    <input type="text" name="pay_amount" style="text-align: left; direction: ltr">
                    <label>مبلغ پرداختی</label>
                </div>
            </div>
            <div class="input textarea">
                <textarea name="description"></textarea>
                <label>دلیل ثبت نام را بنویسید</label>
            </div>
            <label>
                <input type="checkbox" name="check" value="on">
                از ثبت نام این کاربر مطمئن هستم.
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ارسال</button>
        </div>
    </div>
</form>
