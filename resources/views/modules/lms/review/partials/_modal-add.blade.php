<div class="modal" id="modal-add-review" >
    <form class="card ajax-form" method="post" data-after-success="refresh" action="{{ route('lms.review.add') }}" data-jsc="ajax-form">
        @csrf
        <div class="header">
            <i class="icon si-plus-square"></i>
            ثبت ریویوی جدید
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">کاربر</label>
                        <select name="user_id" id="" class="select2">
                            <option></option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->real_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">دوره</label>
                        <select name="product_id" id="" class="select2">
                            <option></option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <label class="min-w-fit">امتیاز</label>
                        <select name="rate" class="select2">
                            <option></option>
                            <option value="" selected="selected">انتخاب کنید ...</option>
                            @foreach($reviewRate as $rate)
                                <option value="{{ $rate->value }}">{{ $rate->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input textarea">
                        <textarea name="comment" rows="2"></textarea>
                        <label>توضیحات درخواست کاربر را بنویسید</label>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-group">
                        <input type="text" class="ltr" name="audio_url" value="" placeholder="فایل صوتی ریویو">
                        <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-group">
                        <input type="text" class="ltr" name="video_url" value="" placeholder="فایل ویدیویی ریویو">
                        <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ذخیره اطلاعات</button>
        </div>
    </form>
</div>
