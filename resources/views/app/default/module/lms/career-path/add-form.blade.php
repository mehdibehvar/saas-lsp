@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش مسیر شغلی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش مسیر شغلی</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="{{ route('lms.career-path.save')}}" data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="career_path_id" value="{{ $careerPath->id ?? '' }}">

                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row align-items-center">
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa" value="{{ $careerPath->name_fa ?? '' }}">
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group ltr">
                                    <label>English name</label>
                                    <input type="text" name="name_en" value="{{ $careerPath->name_en  ?? ''}}">
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group ltr">
                                    <label>Slug</label>
                                    <input type="text" name="slug" value="{{ $careerPath->slug ?? '' }}">
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group">
                                    <label>کاربر</label>
                                    <select name="user_id" id="" class="select-js-user">
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->real_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group">
                                    <label>والد</label>
                                    <select name="parent_id" id="" class="select-js-parent">
                                        @foreach($careerPaths as $careerPath)
                                            <option
                                                value="{{ $careerPath->id }}">{{ $careerPath->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="input-group">
                                    <label>مدت زمان پیشنهادی</label>
                                    <input type="text" name="days_to_complete" placeholder="تعداد روز">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>
                                    <input type="checkbox" class="switch"
                                           name="is_template" {{ isset($careerPath)  ? ($careerPath->is_template ? 'checked' : '') : ''  }}>
                                    یک تمپلیت است
                                </label>
                            </div>
                            <div class="col-sm-6">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit float-start">ذخیره
                                </button>
                            </div>

                            <div class="col-12">
                                <div class="line-separator">مسیر شغلی</div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-xl-4">
                                        <div class="card text-pattern primary h-100">
                                            <div class="header">
                                                <i class="si-star"></i>
                                                دوره‌های تکنیکال
                                            </div>
                                            <div class="px-2">
                                                <div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                    <div class="accordion expanded">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-full">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="card text-pattern warning h-100">
                                            <div class="header">
                                                <i class="si-flag-2"></i>
                                                مهارت نرم
                                            </div>
                                            <div class="px-2">
                                                <div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                    <div class="accordion expanded">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-full">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="card text-pattern purple h-100">
                                            <div class="header">
                                                <i class="si-thumbs-up"></i>
                                                دوره‌های کاربردی
                                            </div>
                                            <div class="px-2">
                                                <div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('lesson') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="accordion">
                                                        <div class="label">
                                                            <i class="icon hoverable si-arrows-move-2-r"></i>
                                                            <span class="truncate fw-700">{{ FAKER('course') }}</span>
                                                        </div>
                                                        @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                            <div class="px-3 mb-0">
                                                                <i class="icon hoverable si-align-right-r"></i>
                                                                <span class="truncate">{{ FAKER('lesson') }}</span>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-full">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="line-separator mb-5">
                                    فایل‌های صوتی و متنی
                                    <button class="sm btn-success me-auto">
                                        <i class="si-plus-r"></i>
                                        متن
                                    </button>
                                    <button class="sm btn-success me-3">
                                        <i class="si-plus-r"></i>
                                        صوت
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="list-row">
                                    <div class="content">
                                        <div class="scrollable">
                                            <img class="avatar lg"
                                                 src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                                                 alt="">
                                            <div class="list-col">
                                                <span class="title">{{ FAKER('full_name') }}</span>
                                                <small class="subtitle">
                                                    {{ FAKER('date') }}
                                                </small>
                                            </div>
                                            <div class="separator si-mic"></div>
                                            <div class="list-col">
                                                <span class="title">
                                                    <audio controls=""><source
                                                            src="https://up.7learn.com/m/c/1-Is-there-a-special-prerequisite-for-learning-Flutter-programming-gpe.mp3"
                                                            type="audio/mpeg"></audio>
                                                </span>
                                            </div>
                                        </div>
                                        <a target="_blank" href="{{ route('lms.product.edit', rand(1,100)) }}"
                                           class="row-icon btn-circle sm si-edit-3"></a>
                                        <a target="_blank" href="{{ route('lms.product.editor', rand(1,100)) }}"
                                           class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                                <div class="list-row">
                                    <div class="content">
                                        <div class="scrollable">
                                            <img class="avatar lg"
                                                 src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"
                                                 alt="">
                                            <div class="list-col">
                                                <span class="title">{{ FAKER('full_name') }}</span>
                                                <small class="subtitle">
                                                    {{ FAKER('date') }}
                                                </small>
                                            </div>
                                            <div class="separator si-comment-text"></div>
                                            <div class="list-col xl">
                                                <span class="title">{{ FAKER('comment') }}</span>
                                            </div>
                                        </div>
                                        <a target="_blank" href="{{ route('lms.product.edit', rand(1,100)) }}"
                                           class="row-icon btn-circle sm si-edit-3"></a>
                                        <a target="_blank" href="{{ route('lms.product.editor', rand(1,100)) }}"
                                           class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit float-start">ذخیره مسیر
                                    شغلی
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="ajax-response"></div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100'
        });
        $('.select-js-parent').magicSuggest({
            placeholder: 'تایپ کنید...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
