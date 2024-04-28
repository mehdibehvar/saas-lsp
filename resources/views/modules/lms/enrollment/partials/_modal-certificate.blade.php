<form class="modal" id="modal-certification" data-after-success="refresh"
{{--      action="{{ safe_route('lms.enrollment.add-certification') }}"--}}
      method="POST" data-jsc="ajax-form">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-verified"></i>
            صدور گواهی پایان دوره
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <p class="col-sm-12">
                <h3 style="text-align: center">به زودی پیاده سازی میشود</h3></p>
            </div>
{{--            <div class="row">--}}
{{--                <div class="col-sm-6">--}}
{{--                    <div class="input-group">--}}
{{--                        <label>کاربر</label>--}}
{{--                        <select name="user_id" class="select-js-certificate-user">--}}
{{--                            @foreach($users as $user)--}}
{{--                                <option value="{{ $user->id }}">{{ $user->real_name }}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-sm-6">--}}
{{--                    <div class="input">--}}
{{--                        <input type="text" name="fullname">--}}
{{--                        <label>نام شناسنامه ای کامل</label>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-sm-6">--}}
{{--                    <div class="input-group">--}}
{{--                        <label>دوره</label>--}}
{{--                        <select name="product_id" class="select-js-certificate-course">--}}
{{--                            @foreach($onSaleProducts as $product)--}}
{{--                                <option value="{{ $product->id }}">{{ $product->title }}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-sm-6">--}}
{{--                    <div class="input-group">--}}
{{--                        <label>نمره گواهینامه</label>--}}
{{--                        <select name="grade" id="">--}}
{{--                            <option value="">انتخاب کنید ...</option>--}}
{{--                            <option value="A">A</option>--}}
{{--                            <option value="B">B</option>--}}
{{--                            <option value="C">C</option>--}}
{{--                            <option value="D">D</option>--}}
{{--                        </select>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-sm-6">--}}
{{--                    <div class="input">--}}
{{--                        <input class="ltr datepicker" type="text" name="exported_at">--}}
{{--                        <label>تاریخ صدور</label>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-12">--}}
{{--                    <label>--}}
{{--                        <input type="checkbox" name="check" value="on">--}}
{{--                        از صدور گواهی مطمئن هستم--}}
{{--                    </label>--}}
{{--                </div>--}}
        </div>
    </div>
{{--        <div class="footer">--}}
{{--            <button class="btn-primary w-100">ارسال</button>--}}
{{--        </div>--}}
    </div>
</form>
