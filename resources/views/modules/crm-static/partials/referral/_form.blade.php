<div class="list-row-simple bg-white m-0">
    <form method="POST" action="/" class="row" data-jsc="ajax-form" data-after-success="refresh">
        @csrf

        <div class="col-xl-6 col-lg-12 col-md-6">
            <div class="input-group">
                <label>همکار</label>
                <select name="" class="select2_users"></select>
            </div>
        </div>
        <div class="col-xl-6 col-lg-12 col-md-6">
            <div class="input-group">
                <label>مرحله</label>
                <select name="">
                    <option value="">مرحله</option>
                </select>
            </div>
        </div>
        <div class="col-12">
            <textarea name="" placeholder="توضیح ..."></textarea>
        </div>
        <div class="col-lg-6 col-sm-8">
            <div class="input-group">
                <label>پیگیری بعدی</label>
                <input type="text" name="" class="datepicker-end ltr">
            </div>
        </div>
        <div class="col-lg-6 col-sm-4">
            <button type="submit" class="btn-success px-5 float-start w-100 w-md-fit">ارسال</button>
        </div>
    </form>
</div>

