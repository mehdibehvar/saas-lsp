<?php
$array = array("مدیریت","مهارت سخت","مهارت نرم","شخصیت");
$rand_type = $array[rand(0,2)];
?>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ FAKER('competency_name_fa') }}</span>
                <small class="subtitle">{{ FAKER('competency_name_en') }}</small>
            </div>
            <div class="separator si-layers-r"></div>
            <div class="list-col">
                <span class="title">{{ $rand_type }}</span>
                <small class="subtitle">نوع شایستگی</small>
            </div>
        </div>
        <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footer-edit"></button>
        <button class="row-icon btn-circle sm si-trash" data-jsc="modal#modal-delete-{{$i}}"></button>
    </div>
    <div class="footer footer-edit">
        <form method="post" action="" class="card-inline row" data-after-success="refresh" enctype="multipart/form-data" novalidate="novalidate">
            <div class="col-md-3 col-sm-6">
                <div class="input-group">
                    <label class="min-w-fit">نام فارسی</label>
                    <input type="text" name="name_fa">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="input-group ltr">
                    <label class="min-w-fit">Latin Name</label>
                    <input type="text" name="name_en">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="input-group">
                    <label class="min-w-fit">نوع</label>
                    <select name="type" class="select-js-type">
                        <option value="personality">شخصیت</option>
                        <option value="soft_skill">مهارت نرم</option>
                        <option value="hard_skill">مهارت سخت</option>
                        <option value="management">مدیریت</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 me-auto">
                <button type="submit" class="btn-primary float-start">
                    ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
            <div class="col-12">
                <div class="ajax-response"></div>
            </div>
        </form>
    </div>
    <div class="modal sm" id="modal-delete-{{$i}}">
        <form class="card ajax-form" method="post" action="" data-after-success="refresh">
            <input type="hidden" name="item_id" value="id number">
            <div class="header text-danger" style="background: var(--danger-3)">
                <i class="icon si-trash"></i>
                حذف شایستگی
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <label>
                    <input type="checkbox" name="confirmation_text" value="imsure" id="dis">
                    از حذف این شایستگی مطمئن هستم
                </label>
            </div>
            <div class="footer">
                <button class="btn-danger w-100">حذف</button>
            </div>
        </form>
    </div>

</div>
