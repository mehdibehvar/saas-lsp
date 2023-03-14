<div class="line-separator text-primary first">اکسپورت ماژول</div>
<form class="ajax-form" method="post" action="{{ route('platform.module.export') }}">
    @csrf
    <div class="row mb-5 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
        </div>
        <div class="col-sm-8">
            @foreach($modules as $module)
                <label class="ms-3">
                    <input type="checkbox" name="modules[]"
                           value="{{ $module->id }}" checked="checked">
                    {{ $module->type->toPersian() . ': ' . $module->name_fa }}
                </label>
            @endforeach
        </div>
    </div>
    <div class="row my-3 align-items-center">
        <div class="col-12 ltr">
            <button type="submit" class="btn-primary px-5">اکسپورت ماژول ها</button>
        </div>
    </div>
    <div class="ajax-response mt-4"></div>
</form>
<div class="line-separator text-primary">ایمپورت ماژول</div>
<form class="ajax-form" method="post" action="{{ route('platform.module.import') }}"
      enctype="multipart/form-data">
    @csrf
    <div class="my-3 mt-5 row align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">ایمپورت ماژول</label>
        </div>
        <div class="col-lg-3">
            <label class="btn sm w-100" for="import">
                <i class="si-file-upload"></i>
                قرار دادن فایل json ماژول
                <input type="file" name="import" id="import" class="d-none">
            </label>
        </div>
    </div>
    <div class="my-3 mt-5 row align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">آپدیت ماژول تکراری</label>
            <span>بازنویسی رکوردهای از قبل ثبت شده</span>
        </div>
        <div class="col-sm-8">
            <label class="ms-3">
                <input type="hidden" name="update" value="false" checked="checked">
                <input class="switch" type="checkbox" name="update"
                       value="true">
                فعال و غیرفعال
            </label>
        </div>
    </div>
    <div class="row my-3 align-items-center">
        <div class="col-12 ltr">
            <button type="submit" class="btn-success px-5">ایپمورت ماژول ها</button>
        </div>
    </div>
    <div class="ajax-response mt-4"></div>
</form>
<div class="line-separator text-primary">حذف ماژول</div>
<form class="ajax-form" method="post" action="{{ route('platform.module.flush') }}">
    @csrf
    <div class="row mb-5 align-items-center">
        <div class="col-sm-4">
            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
        </div>
        <div class="col-sm-8">
            @foreach($modules as $module)
                <label class="ms-3">
                    <input type="checkbox" name="modules[]"
                           value="{{ $module->id }}">
                    {{ $module->type->toPersian() . ': ' . $module->name_fa }}
                </label>
            @endforeach
        </div>
    </div>
    <div class="row my-3 align-items-center">
        <div class="col-12 ltr">
            <button type="submit" class="btn-danger px-5">حذف ماژول ها</button>
        </div>
    </div>
    <div class="line-separator text-primary">مدیریت ماژول</div>
    <div class="row">
        <div class="justify-content-end">
            <button href="#" class="btn btn-success m-1"
                    data-jsc="ajax-request" data-after-success="refresh"
                    data-ajax='{"route": "{{ route('platform.module.auto.fetch') }}","_token":"{{ csrf_token() }}"}'>
                واکشی
                ماژول‌ها
            </button>
            <span>دریافت اطلاعات ماژول های جدید که در جدول ماژول نیست</span>
        </div>
        <div class="justify-content-end">
            <button href="#" class="btn btn-danger m-1"
                    data-jsc="modal#action-modal" data-after-success="refresh"
                    data-modal='{"action":"{{ route('platform.module.reset.factory') }}","backurl":"{{ route('platform.module.management') }}","header":"بازگشت به پیشفرض ها","message":"آیا قصد دارید تمام ماژول ها رو حذف و مجددا واکشی کنید؟","btn":"حذف و واکشی مجدد"}'>
                بازگشت به پیشفرض‌ها
            </button>
            <span>پاک شدن تمام ماژول ها و واکشی مجدید ماژول های جدید</span>
        </div>
    </div>
    <div class="ajax-response mt-4"></div>
</form>
