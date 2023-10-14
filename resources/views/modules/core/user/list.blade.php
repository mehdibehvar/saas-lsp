@extends('layouts.base')
@section('title', 'کاربران')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-2','input_class' => 'start'])
                <div class="col-xl-3 col-sm-4 col-6 me-auto text-start">
                    <a href="#" data-jsc="modal#modal-create-user" class="btn-circle si-plus-square sm"
                       data-tooltip="ایجاد کاربر جدید">
                    </a>
                    <a href="{{ route('core.user.import') }}" class="btn-circle sm si-import-2"
                       data-tooltip="ایمپورت دسته جمعی کاربران"></a>
                    @if(auth()->user()->hasPosition('platform_owner'))
                        <a href="{{ route('core.role.list') }}" class="btn-circle si-shield-check sm"
                           data-tooltip="نقش‌های کاربری"></a>
                    @endif
                </div>
            </div>
            <div class="content">
                @foreach($users as $user)
<<<<<<< HEAD
                    {{--                active--}}
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar lg" src="{{ $user?->avatar_url  }}"
                                     data-tooltip=" آیدی کاربر: {{ $user->id }}">
                                <div class="list-col md">
                                    <span class="title">{{ $user?->real_name ?? $user?->display_ame }}
                                        <small
                                            class="subtitle me-1">{{ !is_null($user?->mobile) ? to_persian($user->mobile) : ''}}</small>
                                    </span>
                                    <small class="subtitle">{{ $user?->email }}</small>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col">
                                    <span class="title">{{ $user->position?->name_fa }}</span>
                                    <small class="subtitle">ثبت نام در {{ $user->created_at_in_persian }}</small>
                                </div>
                                {{--                                <div class="list-col">--}}
                                {{--                                    <small class="title">seo</small>--}}
                                {{--                                    <small class="subtitle">google</small>--}}
                                {{--                                </div>--}}
                            </div>
                            @if(!$user->hasPosition('platform_owner'))
                                <a href="{{ route('core.user.login-as', $user->id) }}"
                                   class="row-icon btn-circle sm si-user-arrow-right"
                                   data-tooltip="ورود به اکانت {{ $user->real_name }}"></a>
                            @endif
                            <span class="row-icon btn-circle sm si-shield-check"
                                  data-jsc="footer.collapse-content-role" data-tooltip="نقش کاربر"></span>
                            <span class="row-icon btn-circle sm si-edit-3"
                                  data-jsc="footer.collapse-content-info" data-tooltip="ویرایش کاربر"></span>
                            <a href="{{ route('core.user.resume.form', $user->id) }}"
                               class="row-icon btn-circle sm si-clipboard-check" data-tooltip="رزومه"></a>
                        </div>
                        {{--                    active--}}
                        <div class="footer">
                            <div class="card-inline table-responsive">
                                <table class="text-center">
                                    <caption>
                                        <div class="caption">
                                            لیست خرید های کاربر
                                            <span class="badge-success me-auto">
                                        {{ $user->payment_sum }}
                                        تومان
                                    </span>
                                            <span class="badge-primary">
                                        {{ $user->payment_count }}
                                        خرید
                                    </span>
                                        </div>
                                    </caption>
                                    <thead>
                                    <tr>
                                        <th class="text-end">عنوان دوره</th>
                                        <th>نوع ثبت نام</th>
                                        <th>تاریخ ثبت نام</th>
                                        <th>تاریخ انقضا</th>
                                        <th>تعهد پرداخت</th>
                                        <th class="text-start">پرداختی</th>
                                    </tr>
                                    </thead>
                                    <tbody class="b-0">
                                        <?php $rand_number = rand(1, 4) ?>
                                    {{--                                $user->enrollments--}}
                                    @foreach( [] as $enrollment)
                                        <tr>
                                            <td class="text-end">{{ $enrollment->product->title }}</td>
                                            <td>-</td>
                                            <td>{{ $enrollment->created_at }}</td>
                                            <td>{{ $enrollment->support_expiration_date }}</td>
                                            <td>-</td>
                                            <td class="text-start fw-700"><?= FAKER('price') ?></td>
                                        </tr>
                                    @endforeach
                                    <tr class="text-success">
                                        <td colspan="4" class="text-end fw-700"> مجموع
                                            برای {{ /*$user->enrollments->count()*/ 0 }} دوره
                                        </td>
                                        <td class="fw-700"><?= FAKER('price') ?></td>
                                        <td class="fw-700 text-start"><?= FAKER('price') ?></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="footer collapse-content-role">
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-position') }}" data-jsc="ajax-form">
                                <p>صرفا برای کارمندان سازمان نقشی غیر از نقش کاربر عادی را تعریف میکنید</p>

                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-4 col-md-4 col-8">
                                    <div class="input-group">
                                        <label>نقش فعلی</label>
                                        <select name="position_id" class="select2">
                                            <option></option>
                                            @foreach($positions as $position)
                                                <option
                                                    value="{{ $position->id }}" {{ $user->position?->id == $position->id ? 'selected' : '' }}>{{ $position->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-1 col-md-2 col-4">
                                    <button class="btn-primary w-100 sm">ذخیره</button>
                                </div>
                            </form>
                        </div>

                        <div class="footer collapse-content-info">
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-mobile-directly') }}" data-jsc="ajax-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-2 col-md-3">
                                    <span class="card-title"><i class="si-info"></i> تغییر شماره موبایل:</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-8">
                                    <div class="input">
                                        <input type="text" name="mobile" class="ltr" value="{{ $user->mobile }}">
                                        <label>شماره موبایل</label>
                                    </div>
                                </div>
                                <div class="col-xl-1 col-md-2 col-4">
                                    <button class="btn-primary w-100">ذخیره</button>
                                </div>
                                <div class="col-12">
                                    <p class="card-text"> قبل از تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                                        مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                                        و پیامکی برای شما ارسال نماید.</p>
                                </div>
                            </form>
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-password-directly') }}" data-jsc="ajax-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تغیر رمز عبور :</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="password" class="ltr"
                                               value="{{ \Illuminate\Support\Str::random(12) }}">
                                        <label>رمز عبور</label>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5">
                                    <label class="me-3 me-sm-0">
                                        <input type="checkbox" name="check">
                                        مطمئنم
                                    </label>
                                </div>
                                <div class="col-xl-1 col-md-2 col-sm-2">
                                    <button class="btn-primary w-100">ذخیره</button>
                                </div>
                                <div class="col-12">
                                    <p class="card-text">قبل از تغیر ایمیل یا پسورد کاربر حتما باید اطلاعات هویتی شامل
                                        کارت ملی و تصویر و ایمیل او را تایید
                                        نمایید. برای اینکار با ایمیل شخصی یا شرکت یک کد خاص و رندم (مثلا 8C1yXRUNZT) به
                                        آدرس iamamirsajklehi@gmail.com ارسال
                                        نمایید تا کاربر آن را به شما بدهد و از صحت دسترسی کاربر به ایمیلش مطمئن شوید. پس
                                        از این کار می توانید ایمیل یا رمز او را
                                        از فرم های زیر تغیر دهید:</p>
                                </div>
                            </form>
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-email-directly') }}" data-jsc="ajax-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تغییر ایمیل :</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="email" class="ltr" value="{{ $user->email }}">
                                        <label>ایمیل</label>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5">
                                    <label>
                                        <input type="checkbox" name="check">
                                        مطمئنم
                                    </label>
                                </div>
                                <div class="col-xl-1 col-md-2 col-sm-2">
                                    <button class="btn-primary w-100">ذخیره</button>
                                </div>
                            </form>
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-name-directly') }}" data-jsc="ajax-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تغییر نام :</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="real_name" value="{{ $user?->real_name }}">
                                        <label>نام اصلی</label>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="display_name" value="{{ $user?->display_name }}">
                                        <label>نام نمایشی</label>
                                    </div>
                                </div>
                                <div class="col-xl-1 col-md-2 col-sm-2">
                                    <button class="btn-primary w-100">ذخیره</button>
                                </div>
                            </form>
                            <form class="card-inline row ajax-form" method="post"
                                  action="{{ route('core.user.update-verification-info') }}" data-jsc="ajax-form">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تایید کاربر :</span>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5">
                                    <label>
                                        @if(!$user->emailVerified())
                                            <input type="checkbox" name="email_verified" value="true">
                                            تایید ایمیل
                                        @else
                                            ایمیل تایید شده
                                        @endif
                                    </label>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5 me-2">
                                    <label>
                                        @if(!$user->mobileVerified())
                                            <input type="checkbox" name="mobile_verified" value="true">
                                            تایید شماره همراه
                                        @else
                                            شماره تایید شده
                                        @endif
                                    </label>
                                </div>
                                @if(!$user->emailVerified() or !$user->mobileVerified())
                                    <div class="col-xl-1 col-md-2 col-sm-2">
                                        <button class="btn-primary w-100">ذخیره</button>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                    {{--                    @relativeInclude('partials._user-item')--}}
=======
                    @relativeInclude('partials._user-item')
>>>>>>> develop
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $users->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add-user')
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('select[name=position_id], select[name=position], select[name^=other_positions]').select2({
                ajax: {
                    url: '{{ route('hr.position.getForSelect', ['column' => 'id']) }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.name_fa,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endpush
