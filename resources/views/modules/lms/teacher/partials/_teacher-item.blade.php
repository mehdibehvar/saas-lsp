<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $teacher->user->avatar_url }}"
                 alt="{{ $teacher->user->real_name }}">
            <div class="list-col">
                <small class="subtitle">مدرس</small>
                <span class="title">{{ $teacher->user->real_name }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <small class="subtitle">موبایل</small>
                <span class="title">{{ $teacher->user->mobile }}</span>
            </div>
            <div class="list-col">
                <small class="subtitle">ایمیل</small>
                <span class="title">{{ $teacher->user->email }}</span>
            </div>
        </div>
        <span href="" class="row-icon btn-circle sm si-edit-3" data-jsc="footer.footedit"
              data-tooltip="ویرایش استاد"></span>
        <a href="{{ route('core.user.resume.form', $teacher->user->id) }}"
           class="row-icon btn-circle sm si-clipboard-check" data-tooltip="رزومه"></a>
    </div>
    <div class="footer footedit">
        <form class="card-inline row ajax-form" method="post" data-jsc="ajax-form"
              action="{{ route('lms.teacher.update', $teacher->id) }}">
            @csrf
            @method('put')
            <div class="col-12">
                <span class="card-title">ویرایش مدرس :</span>
            </div>
            <div class="col-xl-3 col-sm-4 mt-3 mt-sm-0">
                <div class="input">
                    <input type="text" name="real_name" value="{{ $teacher->user->real_name }}">
                    <label>نام مدرس</label>
                </div>
            </div>
            <div class="col-xl-3 col-sm-4 mt-2 mt-sm-0">
                <div class="input">
                    <input type="text" name="slug" class="ltr" value="{{ $teacher->user->slug }}">
                    <label>اسلاگ (نام کاربری انگلیسی)</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-3">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        </form>
    </div>
</div>
