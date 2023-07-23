<form class="list-row-simple bg-secondary-7 m-0 user-file-form d-none" method="POST" action="/" data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <select class="sm" name="" id="">
                <option value="">نوع</option>
            </select>
        </div>
        <div class="col-md-4 col-sm-6">
            <input type="text" class="sm datepicker-end" name="" placeholder="تاریخ پیگیری بعدی"/>
        </div>
        <div class="col-md-5 d-none d-md-inline">
            <button class="btn-success sm float-start px-4">ثبت</button>
        </div>
        <div class="col-12">
            <textarea name="" id="" placeholder="توضیحات ..."></textarea>
        </div>
        <div class="col-12 d-flex d-md-none">
            <button class="btn-success sm px-4 me-auto w-100 w-sm-fit">ثبت</button>
        </div>
    </div>
</form>
