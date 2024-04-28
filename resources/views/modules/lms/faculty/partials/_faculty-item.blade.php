<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$user"></x-user-info>
            <div class="list-col sm">
                <small class="subtitle">سطح ارشدیت</small>
                <span class="title">{{ $user->resume ? $user->resume->type->toPersian() .' ('.$user->resume->level->toPersian().')' : 'تکمیل نشده' }}</span>
            </div>
            <div class="list-col sm">
                <small class="subtitle">امتیاز</small>
                <span class="title">{{ $user->resume?->score ?? 0 }}</span>
            </div>
            <div class="list-col">
                <small class="subtitle">دوره</small>
                <span class="title">
                    <ul>
                        @foreach($user->productFaculty as $product)
                            <li>{{ $product->title .' ('. \App\Modules\LMS\Faculty\Enums\FacultyLevel::tryFrom($product->pivot->level)->toPersian() . ')' }}</li>
                        @endforeach
                    </ul>
                </span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-edit-3 " data-jsc="footer.footedit" data-tooltip="ویرایش منتور"></span>
        <a href="{{ safe_route('core.user.resume.form', $user->id) }}"
           class="row-icon btn-circle sm si-clipboard-check" data-tooltip="{{$user->resume ? 'مشاهده' : 'تکمیل'}} رزومه"></a>
    </div>

    {{--    active--}}
    <div class="footer footedit">
        <form class="card-inline row ajax-form" method="post" data-jsc="ajax-form"
              action="{{ safe_route('lms.faculty.update', ['id' => $user->id]) }}">
            @csrf
            @method('put')
            <div class="col-12">
                <span class="card-title">ویرایش منتور :</span>
            </div>
            <div class="col-xl-3 col-sm-4 mt-3 mt-sm-0">
                <div class="input">
                    <input type="text" name="real_name" value="{{ $user->real_name }}">
                    <label>نام منتور</label>
                </div>
            </div>
            <div class="col-xl-3 col-sm-4 mt-2 mt-sm-0">
                <div class="input">
                    <input type="text" name="slug" class="ltr" value="{{ $user->slug }}">
                    <label>اسلاگ (نام کاربری انگلیسی)</label>
                </div>
            </div>
            <div class="col-md-2 col-sm-3">
                <button class="btn-primary w-100">ذخیره</button>
            </div>
        </form>
    </div>
</div>
