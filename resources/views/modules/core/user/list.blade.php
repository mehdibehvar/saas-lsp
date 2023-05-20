@extends('layouts.base')
@section('title', 'کاربران')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-4">
                    <a href="#" data-jsc="modal#modal-create-user"  class="btn-success sm w-100">
                        <i class="si-pl us-r icon"></i>
                        افزودن
                        <span class="d-none d-sm-inline">کاربر جدید</span>
                    </a>
                </div>
                <div class="col-xl-2 col-sm-4 col-6">
                    <select name="role" id="" class="select-js-role-header">
                        @foreach($roles as $role)
                            <option value="">{{ $role->name_fa }}</option>
                        @endforeach
                    </select>
                </div>
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-2','input_class' => 'start'])
                <div class="col-xl-2 col-sm-4 col-6 me-auto">
                    <a href="{{ route('core.role.list') }}" class="btn-primary sm w-100">نقش‌های کاربری</a>
                </div>
            </div>
            <div class="content">
                @foreach($users as $user)
                    {{--                active--}}
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar lg" src="{{ \Creativeorange\Gravatar\Facades\Gravatar::get($user->email) }}"
                                     alt="{{ $user->real_name }}">
                                <div class="list-col">
                                    <span class="title">{{ $user->real_name }}</span>
                                    <small class="subtitle">ثبت نام در {{ $user->created_at_in_persian }}</small>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col">
                                    <span class="title">نقش کاربری:</span>
                                    <small class="subtitle">{{ $user->role_in_string }}</small>
                                </div>
                                <div class="list-col">
                                    <span class="title">{{ $user->mobile }}</span>
                                    <small class="subtitle">{{ $user->email }}</small>
                                </div>
                                <div class="list-col">
                                    <small class="title">seo</small>
                                    <small class="subtitle">google</small>
                                </div>
                            </div>
                            <a href="{{ route('core.user.login-as', $user->id) }}"
                               class="row-icon btn-circle sm si-user-arrow-right"
                               title="ورود به اکانت {{ $user->real_name }}"></a>
                            <a href="" class="row-icon active btn-circle sm si-credit-card"></a>
                            <a href="" class="row-icon btn-circle sm si-shield-check"></a>
                            <a href="" class="row-icon btn-circle sm si-edit-3"></a>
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
                                    <tbody class="border-0">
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
                        {{--                    active--}}
                        <div class="footer">
                            <div class="card-inline row">
                                <div class="col-xl-2 col-md-3">
                                    <span class="card-title">نقش های فعلی</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-8">
                                    <select name="" id="" class="select-js-role">
                                        @foreach($roles as $role)
                                            <option
                                                value="{{ $role->name }}" {{ in_array($role->name, $user->roles) ? 'selected' : '' }}>{{ $role->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-xl-1 col-md-2 col-4">
                                    <button class="btn-primary w-100">ذخیره</button>
                                </div>
                            </div>
                        </div>
                        {{--                    active--}}
                        <div class="footer">
                            <div class="card-inline row">
                                <div class="col-xl-2 col-md-3">
                                    <span class="card-title"><i class="si-info"></i> تایید شماره موبایل:</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-8">
                                    <div class="input">
                                        <input type="text" name="" class="ltr" value="{{ $user->mobile }}">
                                        <label>شماره موبایل</label>
                                    </div>
                                </div>
                                <div class="col-xl-1 col-md-2 col-4">
                                    <button class="btn-primary w-100">تایید</button>
                                </div>
                                <div class="col-12">
                                    <p class="card-text"> قبل از تایید شماره موبایل حتما از صحت و درستی موبایل کاربر
                                        مطمئن شوید و از ایشان بخواهید اطلاعات هویتی
                                        و پیامکی برای شما ارسال نماید.</p>
                                </div>
                            </div>
                            <div class="card-inline row">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تغیر رمز عبور :</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="" class="ltr" value="{{ $user->password }}">
                                        <label>رمز عبور</label>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5">
                                    <label class="me-3 me-sm-0">
                                        <input type="checkbox" name="" value="">
                                        مطمئنم
                                    </label>
                                </div>
                                <div class="col-xl-1 col-md-2 col-sm-2">
                                    <button class="btn-primary w-100">تایید</button>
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
                            </div>
                            <div class="card-inline row">
                                <div class="col-xl-2 col-md-3">
                                <span class="card-title">
                                <i class="si-info"></i>
                                تغیر ایمیل :</span>
                                </div>
                                <div class="col-xl-3 col-md-4 col-sm-7 col-7">
                                    <div class="input">
                                        <input type="text" name="" class="ltr" value="{{ $user->email }}">
                                        <label>ایمیل</label>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-md-3 col-sm-3 col-5">
                                    <label>
                                        <input type="checkbox" name="" value="">
                                        مطمئنم
                                    </label>
                                </div>
                                <div class="col-xl-1 col-md-2 col-sm-2">
                                    <button class="btn-primary w-100">تایید</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--                    @relativeInclude('partials._user-item')--}}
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
@section('footer')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-role').magicSuggest({
            placeholder: 'انتخاب نقش‌ها',
            cls: 'select-js w-100'
        });
        $('.select-js-role-header').magicSuggest({
            placeholder: 'نقش کاربری...',
            cls: 'select-js w-100 sm'
        });
    </script>
@endsection
