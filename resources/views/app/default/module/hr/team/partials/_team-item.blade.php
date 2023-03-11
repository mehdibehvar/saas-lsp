<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ $team->icon }}" style="color: {{ FAKER('color') }}"></i>
            <div class="list-col md">
                <span class="title">{{ FAKER('department_fa') }}</span>
                <small class="subtitle">{{ FAKER('department_en') }}</small>
            </div>
            <img class="avatar lg" src="<?=app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">
            <div class="list-col">
                <span class="title">{{ $team->manager->full_name }}</span>
                <small class="subtitle">مدیر تیم</small>
            </div>
            <div class="separator si-users-r"></div>
            <div class="list-col">
                <span class="title">{{ $team->employees_count_in_persian .' کارمند' }}</span>
                <small class="subtitle">{{ PERSIAN_NUMBER(rand(2,100)).' موقعیت شغلی' }}</small>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-info"></a>
        <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footer-edit"></button>
    </div>
    <div class="footer footer-edit">
        <form method="post" action="" class="card-inline row" data-after-success="refresh" enctype="multipart/form-data" novalidate="novalidate">
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <label>نام فارسی</label>
                    <input type="text" name="name_fa">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="input-group ltr">
                    <label>Latin Name</label>
                    <input type="text" name="name_en">
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <label>مدیر</label>
                    <select name="manger_id" class="select-js-manger_id">
                        @for($i=0;$i<10;$i++)
                            <option value="{{ rand(1,100000) }}">{{ FAKER('full_name') }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <label>آیکن</label>
                    <select name="meta['icon']" class="select-js-icon">
                        @for($i=0;$i<10;$i++)
                            <option value="{{ rand(1,100000) }}">{{ FAKER('course_icon') }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="input-group">
                    <label>رنگ</label>
                    <select name="meta['color']" class="select-js-color">
                        @for($i=0;$i<10;$i++)
                            <option class="" style="background: red !important;" value="{{ rand(1,100000) }}">{{ FAKER('color') }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 me-auto">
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
</div>
