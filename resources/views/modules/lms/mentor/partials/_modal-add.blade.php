<div class="modal sm" id="modal-add-mentor">
    <form class="card ajax-form" data-jsc="ajax-form" method="post" action="{{ route('lms.mentor.assign-mentor-to-a-product') }}" data-after-success="refresh">
        @csrf
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن منتور
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="user_id" id="" class="select-js-user">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->real_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label>دوره</label>
                <select name="product_id" id="" class="select-js-courses">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label>سطح مانیتورینگ</label>
                <select name="level" id="" class="select-js-level">
                    @foreach($mentorsLevel as $level)
                        <option value="{{ $level->value }}">{{ $level->value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <label>دستیار استاد هست؟</label>
                </div>
                <div class="col-sm-6 d-flex align-items-center">
                    <label class="ms-4">
                        <input type="radio" name="is_assistant" value="0" checked="checked"> خیر
                    </label>
                    <label>
                        <input type="radio" name="is_assistant" value="1"> بله
                    </label>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </form>
</div>
