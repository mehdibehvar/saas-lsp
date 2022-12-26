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
            <form class="content padding ajax-form" method="post" action="http://localhost:8080/app/product/save">
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row align-items-center">
                            <div class="col-xl-6">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="input-group ltr">
                                    <label>English name</label>
                                    <input type="text" name="name_en">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="input-group ltr">
                                    <label>Slug</label>
                                    <input type="text" name="slug">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <label class="float-start">
                                    <input type="checkbox" class="switch" name="is_template">
                                    یک تمپلیت است
                                </label>
                            </div>
                            <div class="col-xl-4">
                                <div class="input-group">
                                    <label>کاربر</label>
                                    <select name="user_id" id="" class="select-js-user"></select>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="input-group">
                                    <label>والد</label>
                                    <select name="parent_id" id="" class="select-js-parent"></select>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="input-group">
                                    <label>مدت زمان پیشنهادی</label>
                                    <input type="text" name="days_to_complete" placeholder="تعداد روز">
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit float-start">ذخیره</button>
                            </div>
                            <div class="col-12">
                                <div class="line-separator">مسیر شغلی</div>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card text-pattern success">
                                            <div class="header">
                                                <i class="si-star"></i>
                                                دوره‌های تکنیکال
                                                <a href="#" class="btn-success sm si-plus-r me-auto"></a>
                                            </div>
                                            <div class="">
                                                @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                    <div class="list-row active" style="background: transparent">
                                                        <div class="content overflow-x-scroll">
                                                            <i class="icon sm si-arrows-move-2-r"></i>
                                                            <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                                                            <span class="title lg">{{ FAKER('course').' ('.PERSIAN_NUMBER(rand(1,100)).'جلسه)' }}</span>
                                                            <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                                                            <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                                                        </div>
                                                        <div class="footer active">
                                                            <div class="card-inline padding-0 table-responsive overflow-x-scroll">
                                                                <table class="flex-align-item-center gap-0 item-padding">
                                                                    <tbody>
                                                                    @for($i=1;$i<rand(2,7);$i++)
                                                                        <tr>
                                                                            <td class="hover-action">
                                                                                <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                                                                <input type="checkbox" class="switch mx-sm-4 mx-3">
                                                                                <span class="fw-600">{{ FAKER('lesson') }}</span>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-edit-3 text-warning me-auto"></a>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-trash-2 text-danger ms-0"></a>
                                                                                <span class="badge-success sm me-auto ha-d-none ">{{ PERSIAN_NUMBER(rand(1,100)) }} <i class="si-play-circle"></i></span>
                                                                            </td>

                                                                        </tr>
                                                                    @endfor
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card text-pattern warning">
                                            <div class="header">
                                                <i class="si-flag-2"></i>
                                                مهارت نرم
                                                <a href="#" class="btn-warning sm si-plus-r me-auto"></a>
                                            </div>
                                            <div class="">
                                                @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                    <div class="list-row active" style="background: transparent">
                                                        <div class="content overflow-x-scroll">
                                                            <i class="icon sm si-arrows-move-2-r"></i>
                                                            <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                                                            <span class="title lg">{{ FAKER('course').' ('.PERSIAN_NUMBER(rand(1,100)).'جلسه)' }}</span>
                                                            <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                                                            <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                                                        </div>
                                                        <div class="footer active">
                                                            <div class="card-inline padding-0 table-responsive overflow-x-scroll">
                                                                <table class="flex-align-item-center gap-0 item-padding">
                                                                    <tbody>
                                                                    @for($i=1;$i<rand(2,7);$i++)
                                                                        <tr>
                                                                            <td class="hover-action">
                                                                                <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                                                                <input type="checkbox" class="switch mx-sm-4 mx-3">
                                                                                <span class="fw-600">{{ FAKER('lesson') }}</span>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-edit-3 text-warning me-auto"></a>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-trash-2 text-danger ms-0"></a>
                                                                                <span class="badge-success sm me-auto ha-d-none ">{{ PERSIAN_NUMBER(rand(1,100)) }} <i class="si-play-circle"></i></span>
                                                                            </td>

                                                                        </tr>
                                                                    @endfor
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card text-pattern danger">
                                            <div class="header">
                                                <i class="si-thumbs-up"></i>
                                                دوره‌های کاربردی
                                                <a href="#" class="btn-danger sm si-plus-r me-auto"></a>
                                            </div>
                                            <div class="">
                                                @for($ii = 0;$ii<=rand(1,2);$ii++)
                                                    <div class="list-row active" style="background: transparent">
                                                        <div class="content overflow-x-scroll">
                                                            <i class="icon sm si-arrows-move-2-r"></i>
                                                            <input type="checkbox" class="switch ms-2 ms-sm-4 me-sm-2">
                                                            <span class="title lg">{{ FAKER('course').' ('.PERSIAN_NUMBER(rand(1,100)).'جلسه)' }}</span>
                                                            <a target="_blank" href="add.php" class="row-icon btn-circle sm si-edit-3 me-auto"></a>
                                                            <a target="_blank" href="" class="row-icon btn-circle sm si-trash-2"></a>
                                                        </div>
                                                        <div class="footer active">
                                                            <div class="card-inline padding-0 table-responsive overflow-x-scroll">
                                                                <table class="flex-align-item-center gap-0 item-padding">
                                                                    <tbody>
                                                                    @for($i=1;$i<rand(2,7);$i++)
                                                                        <tr>
                                                                            <td class="hover-action">
                                                                                <i class="icon si-arrows-move-2-r text-secondary-70"></i>
                                                                                <input type="checkbox" class="switch mx-sm-4 mx-3">
                                                                                <span class="fw-600">{{ FAKER('lesson') }}</span>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-edit-3 text-warning me-auto"></a>
                                                                                <a target="_blank" href="#" class="ha-show btn-circle xs si-trash-2 text-danger ms-0"></a>
                                                                                <span class="badge-success sm me-auto ha-d-none ">{{ PERSIAN_NUMBER(rand(1,100)) }} <i class="si-play-circle"></i></span>
                                                                            </td>

                                                                        </tr>
                                                                    @endfor
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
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
                                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="">
                                            <div class="list-col">
                                                <span class="title">{{ FAKER('full_name') }}</span>
                                                <small class="subtitle">
                                                    {{ FAKER('date') }}
                                                </small>
                                            </div>
                                            <div class="separator si-mic"></div>
                                            <div class="list-col">
                                                <span class="title">
                                                    <audio controls=""><source src="https://up.7learn.com/m/c/1-Is-there-a-special-prerequisite-for-learning-Flutter-programming-gpe.mp3" type="audio/mpeg"></audio>
                                                </span>
                                            </div>
                                        </div>
                                        <a target="_blank" href="{{ route('lms-product-edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                                        <a target="_blank" href="{{ route('lms-product-editor', rand(1,100)) }}" class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                                <div class="list-row">
                                    <div class="content">
                                        <div class="scrollable">
                                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="">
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
                                        <a target="_blank" href="{{ route('lms-product-edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
                                        <a target="_blank" href="{{ route('lms-product-editor', rand(1,100)) }}" class="row-icon btn-circle sm si-trash"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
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
