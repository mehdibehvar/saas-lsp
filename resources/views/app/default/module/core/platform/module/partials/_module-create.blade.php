<form class="ajax-form" method="post" action="{{ route('platform.module.store') }}"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">اسلاگ</label>
        </div>
        <div class="col-sm-4">
            <div class="input">
                <input type="text" name="slug" class="ltr">
                <label>اسلاگ ماژول را وارد کنید</label>
            </div>
        </div>
    </div>
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">نام انگلیسی</label>
        </div>
        <div class="col-sm-4">
            <div class="input">
                <input type="text" name="name_en" class="ltr">
                <label>نام انگلیسی ماژول را وارد کنید</label>
            </div>

        </div>
    </div>
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">نام فارسی</label>
        </div>
        <div class="col-sm-4">
            <div class="input">
                <input type="text" name="name_fa">
                <label>نام فارسی ماژول را وارد کنید</label>
            </div>
        </div>
    </div>
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">کلاس آیکون</label>
        </div>
        <div class="col-sm-4">
            <div class="input">
                <input type="text" name="icon_class" class="ltr">
                <label>کلاس آیکون ماژول را وارد کنید</label>
            </div>
        </div>
    </div>
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">اسم روت</label>
        </div>
        <div class="col-sm-4">
            <div class="input">
                <select class="ltr select-js-route-names" name="route_name">
                    <option value="">روت را انتخاب کنید</option>
                    @foreach($routeNames as $routeName => $methods)
                        <option value="{{ $routeName }}">{{{ $routeName . ' -> ' . $methods }}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="my-3 mb-4 row align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">توضیحات</label>
        </div>
        <div class="col-lg-4">
            <div class="input textarea">
                <textarea name="description" id="" cols="30" rows="4"></textarea>
                <label>توضیحات ماژول را وارد کنید</label>
            </div>
        </div>
    </div>
    <div class="my-3 mb-4 row align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">وضعیت</label>
        </div>
        <div class="col-sm-8">
            <label class="ms-3">
                <input type="hidden" name="is_active" value="0" checked="checked">
                <input class="switch" type="checkbox" name="is_active"
                       value="1">
                فعال و غیرفعال
            </label>
        </div>
    </div>
    <div class="row mb-4 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block"> ماژول پدر</label>
        </div>
        <div class="col-sm-4">
            <select name="parent_id">
                <option value="0">بدون پدر</option>
                @foreach($modules->where('parent_id',null) as $module)
                    <option value="{{ $module->id }}">{{ $module->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="my-3 mt-5 row align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">ترتیب</label>
        </div>
        <div class="col-sm-2">
            <div class="input">
                <input type="number" name="order">
                <label>ترتیب را وارد نمایید</label>
            </div>
        </div>
    </div>
    <div class="row my-3 align-items-center">
        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ایجاد ماژول</button>
        </div>
    </div>
    <div class="ajax-response mt-4"></div>
</form>
