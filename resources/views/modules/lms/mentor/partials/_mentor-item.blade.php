<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $mentor->user->avatar_url }}"
                 alt="{{ $mentor->user->real_name }}">
            <div class="list-col">
                <small class="subtitle">منتور</small>
                <span class="title">{{ $mentor->user->real_name }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <small class="subtitle">موبایل</small>
                <span class="title">{{ $mentor->user->mobile }}</span>
            </div>
            <div class="list-col">
                <small class="subtitle">ایمیل</small>
                <span class="title">{{ $mentor->user->email }}</span>
            </div>
            <div class="list-col sm">
                <small class="subtitle">سطح</small>
                <span class="title">{{ $mentor->level->toPersian() }}</span>
            </div>
            <div class="list-col">
                <small class="subtitle">دوره</small>
                <span class="title">
                    <?php $mentorProductsTitle = $mentor->products_title; ?>
                    <ul>
                        @foreach($mentorProductsTitle as $title)
                            <li>{{ $title }}</li>
                        @endforeach
                    </ul>
                </span>
            </div>
        </div>
        <span class="title text-success d-none d-md-flex">{{ $mentor->type->toPersian() }}</span>
        <span class="row-icon btn-circle sm si-edit-3 " data-jsc="footer.footedit" data-tooltip="ویرایش منتور"></span>
        <a href="{{ route('core.user.resume.form', $mentor->user->id) }}"
           class="row-icon btn-circle sm si-clipboard-check" data-tooltip="رزومه"></a>
    </div>

    {{--    active--}}
    <div class="footer footedit">
        <form class="card-inline row ajax-form" method="post" data-jsc="ajax-form"
              action="{{ route('lms.mentor.change-level', $mentor->id) }}">
            @csrf
            @method('put')
            <div class="col-xl-2 col-md-3">
                <span class="card-title">سطح منتور</span>
            </div>
            <div class="col-xl-2 col-md-3 col-8">
                <select name="level" id="">
                    @foreach($mentorsLevel as $level)
                        <option
                            value="{{ $level->value }}" {{ $mentor->level == $level ? 'selected': '' }}>{{ $level->value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-xl-1 col-md-2 col-4">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        </form>
        <form class="card-inline row ajax-form" data-jsc="ajax-form" method="post"
              action="{{ route('lms.mentor.set-assistant', $mentor->id) }}">
            @csrf
            @method('put')
            <div class="col-xl-2 col-md-4">
                <span class="card-title">وضعیت دستیاری استاد</span>
            </div>
            <div class="col-md-6 col-sm-8">
                <label class="ms-4">
                    <input type="radio" name="is_assistant"
                           value="1" {{ $mentor->type == \App\Modules\LMS\Faculty\Enums\Type::Assistant ? 'checked' : '' }}>
                    دستیار استاد هست
                </label>
                <label>
                    <input type="radio" name="is_assistant"
                           value="0" {{ $mentor->type != \App\Modules\LMS\Faculty\Enums\Type::Assistant ? 'checked' : '' }}>
                    دستیار استاد نیست
                </label>
            </div>
            <div class="col-xl-1 col-md-2 col-sm-4">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        </form>
        <form class="card-inline row ajax-form" method="post" data-jsc="ajax-form"
              action="{{ route('lms.mentor.delete', $mentor->id) }}">
            @csrf
            @method('delete')
            <div class="col-xl-2 col-sm-4">
                <span class="card-title">حذف از منتورهای دوره</span>
            </div>
            <div class="col-xl-2 col-sm-3 col-4">
                <select name="check" id="">
                    <option value="1">بله</option>
                    <option value="0">خیر</option>
                </select>
            </div>
            <div class="col-xxl-2 col-xl-3 col-sm-4 col-8">
                <button class="btn-danger w-100">
                    <i class="si-trash-r"></i>
                    حذف منتور از دوره
                </button>
            </div>
        </form>
        <form class="card-inline row ajax-form" method="post" data-jsc="ajax-form"
              action="{{ route('lms.mentor.update-user-slug', $mentor->id) }}">
            @csrf
            @method('put')
            <div class="col-xl-2 col-sm-4">
                <span class="card-title">تغیر نام اسلاگ</span>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-5 col-8">
                <div class="input">
                    <input type="text" name="slug" class="ltr" value="{{ $mentor->user->slug }}">
                    <label>اسلاگ</label>
                </div>
            </div>
            <div class="col-xl-1 col-md-2 col-sm-3 col-4">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        </form>
    </div>
</div>
