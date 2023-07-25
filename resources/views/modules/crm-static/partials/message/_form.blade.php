<form class="list-row-simple bg-secondary-7 m-0 message-form d-none" method="POST" action="/"
          data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row">
        <div class="col-lg-3">
            <select class="sm" name="" id="">
                <option value="">کانال</option>
                <option value="">پیامک</option>
                <option value="">ایمیل</option>
                <option value="">واتس‌آپ</option>
                <option value="">تلگرام</option>
            </select>
        </div>
        <div class="col-lg-3">
            <select class="sm" name="" id="">
                <option value="">قالب</option>
            </select>
        </div>
        <div class="col-lg-6">
            <button class="btn-success sm float-start px-4">ارسال</button>
        </div>
        <div class="col-12">
            <textarea name="" id="" rows="3" placeholder="متن پیام ...">سلام میلاد عزیز
وقت بخیر
دوره متخصص php با موفقیت برای شما فعال شد            </textarea>
        </div>
    </div>
</form>
