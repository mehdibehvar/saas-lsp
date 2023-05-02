@extends('layouts.base')
@section('title', 'کارهای من')
@section('content')
    {{--    @if($errors->any())--}}
    {{--        @dd($errors->all())--}}
    {{--    @endif--}}
    <div class="dash-content">
        <section>
            <div class="header row align-items-start">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2','input_class' => ''])
                <div class="col-2 d-flex d-xl-none">
                    <button class="btn-circle sm si-filter-2 filter-btn"></button>
                </div>
                <div class="col-xl-9 col-lg-8 col-sm-9 d-none d-xl-inline filter-content">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4">
                            <a href="#" class="btn-success sm w-100">
                                <i class="si-plus-r icon"></i>
                                <span class="d-lg-none d-xl-inline-flex">تسک</span> جدید
                            </a>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-4 col-6">
                            <a href="?order-by=next_action_date" class="btn sm w-100">تسک‌های امروز</a>
                        </div>
                        <div class="col-xl-2 col-md-4 col-sm-4 col-6">
                            <a href="#" class="btn sm w-100">
                                <i class="si-link-2-r icon"></i>
                                لینک ساز
                            </a>
                        </div>
                        <div class="col-xl-3 col-md-4 col-12 me-auto ltr">
                            <a href="#" class="btn-circle sm si-chart-bar"></a>
                            <a href="#" class="btn-circle sm si-chart-line"></a>
                            <a href="#" class="btn-circle sm si-arrow-swap-r"></a>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="list-separator sm responsive">
                        <span>{{ $myTasksDTO->tasksCount() }} تسک</span>
                        <span>{{ $myTasksDTO->wonTasks() }} تسک موفق</span>
                        <span>{{ $myTasksDTO->wonTasksIncome() }} تومان مبلغ فروش</span>
                        <span><?= PERSIAN_NUMBER(rand(10, 100)) . '٪' . ' نرخ تبدیل' ?></span>
                        <span><?= PERSIAN_NUMBER(rand(1000, 10000)) . ' میلیون تومان میانگین قیمت فروش' ?></span>
                    </div>
                </div>
            </div>
            <div class="content">
                @foreach($myTasksDTO->tasks() as $task)
                    {{--                    active--}}
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                                     alt="{{ FAKER('full_name') }}">
                                <div class="list-col">
                                    <span class="title text-primary">{{ $task->workflow->name_fa }}</span>
                                    <small class="subtitle"><?= FAKER('course') ?></small>
                                </div>
                                <div class="separator"></div>
                                <div class="list-col">
                                <span class="title"><i
                                            class="si-check-circle text-primary"></i>{{ $task->full_name }}</span>
                                    <small class="subtitle">{{ $task->email }}</small>
                                    <a href="tell:{{ $task->mobile }}" class="subtitle">{{ $task->mobile }}</a>
                                </div>
                                <div class="list-col lg">
                                    <span class="title">سبد رها شده <span
                                                class="badge-primary sm">{{ $task->priority_in_persian }}</span></span>
                                    <small
                                            class="subtitle">{{ 'سبد خرید نقدی با مبلغ ' . $task->income . ' تومان'}}</small>
                                </div>
                            </div>
                            <div class="list-col d-none d-lg-flex">
                                <small class="subtitle">پیگیری بعدی</small>
                                <span class="title text-danger">{{ $task->next_action_date }}</span>
                            </div>
                            <span class="title d-none d-md-flex"
                                  title="آخرین پیگیری: ۳ هفته پیش">{{ $task->workflowState->name_fa }}</span>
                            <a href="{{ route('core.user.login-as', $task->owner_id) }}"
                               class="row-icon btn-circle sm si-user-arrow-right"></a>
                            <a href="" class="row-icon active btn-circle sm si-credit-card">
                                <span class="badge xs">{{ $task->sub_tasks_count_in_persian }}</span>
                            </a>
                            <a href="" class="row-icon btn-circle sm si-edit-3"></a>
                            <a href="" class="row-icon btn-circle sm si-phone">
                                <span class="badge xs">{{ $task->sub_tasks_count_in_persian }}</span>
                            </a>
                        </div>
                        {{--                        active--}}
                        <div class="footer">
                            <div class="card-inline table-responsive">
                                <table class="text-center">
                                    <caption>
                                        <div class="caption">
                                            لیست خرید های کاربر
                                            <span class="badge-success me-auto">
                                        {{ $task->user->enrollments_price_sum ?? 0 }}
                                        تومان
                                    </span>
                                            <span class="badge-primary">
                                        {{ $task->user->enrollments_count ?? 0 }}
                                        خرید
                                    </span>
                                        </div>
                                    </caption>
                                    <thead>
                                    <tr>
                                        <th class="text-end">عنوان دوره</th>
                                        <th>پیشرفت</th>
                                        <th>نوع ثبت نام</th>
                                        <th>تاریخ ثبت نام</th>
                                        <th>تاریخ انقضا</th>
                                        <th>تعهد پرداخت</th>
                                        <th class="text-start">پرداختی</th>
                                    </tr>
                                    </thead>
                                    <tbody class="border-0">
                                    {{--$task->user->enrollments--}}
                                    @foreach ([] as $enrollment)
                                        <tr>
                                            <td class="text-end">{{ FAKER('course') }}</td> {{--$enrollment->product->title--}}
                                            <td><?= '%' . PERSIAN_NUMBER(rand(1, 100)) ?></td>
                                            <td>نقدی</td>
                                            <td><?= FAKER('date') ?></td>
                                            <td>-</td>
                                            <td class="fw-700"><?= FAKER('price') ?></td>
                                            <td class="text-start fw-700"><?= FAKER('price') ?></td>
                                        </tr>
                                    @endforeach
                                    <tr class="text-success">
                                        <td colspan="5" class="text-end fw-700"> مجموع برای {{ 2 }}دوره
                                        </td> {{--$task->enrollments->product()->count()--}}
                                        <td class="fw-700"><?= FAKER('price') ?></td>
                                        <td class="fw-700 text-start"><?= FAKER('price') ?></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        {{--                        active--}}
                        <div class="footer">
                            <div class="card-inline">
                                <div class="row justify-content-around align-items-start">
                                    <form class="col-xl-5 col-md-6" method="post"
                                          action="{{ route('bpm.task.update', $task->id) }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $task->user_id }}">
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="card-title">ویرایش تسک :</span>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>مسئول:</label>
                                                    <select name="owner_id">
                                                        @foreach($myTasksDTO->crmUsers() as $user)
                                                            <option
                                                                    value="{{ $user->id }}">{{ $user->real_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>پیگیری بعدی:</label>
                                                    <input type="text" class="datepicker ltr" name="next_action_date"
                                                           value="{{ $task->next_action_date }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>اولویت: </label>
                                                    <select name="priority">
                                                        @foreach($myTasksDTO->taskPriorities() as $taskPriority)
                                                            <option
                                                                    value="{{ $taskPriority->value }}" {{ $taskPriority == $task->priority ? 'selected' : '' }}>{{ $taskPriority->toPersian() }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>نام کاربر</label>
                                                    <input type="text" name="full_name" value="{{ $task->full_name }}"
                                                           placeholder="نام کامل کاربر">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>شماره موبایل</label>
                                                    <input type="text" class="ltr" name="mobile"
                                                           value="{{ $task->mobile }}"
                                                           placeholder="موبایل کاربر (ضروری)">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>ایمیل کاربر</label>
                                                    <input type="text" class="ltr" name="email"
                                                           value="{{ $task->email }}" placeholder="ایمیل کاربر">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="input textarea">
                                                    <textarea name="description"
                                                              rows="2">{{ $task->description }}</textarea>
                                                    <label class="d-inline">توضیحات تماس و پیگیری کاربر را با دقت و کامل
                                                        بنویسید</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn-primary w-100">ثبت</button>
                                            </div>
                                        </div>
                                    </form>
                                    <form class="col-xl-5 col-md-6 mt-3 mt-sm-5 mt-md-0"
                                          action="{{ route('core.user.create') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="card-title">ساخت اکانت کاربری:</span>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>نام کاربر</label>
                                                    <input type="text" name="real_name" value="{{ $task->full_name }}"
                                                           placeholder="نام کامل کاربر">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>شماره موبایل</label>
                                                    <input type="text" class="ltr" name="mobile"
                                                           value="{{ $task->mobile }}"
                                                           placeholder="موبایل کاربر (ضروری)">
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-md-12">
                                                <div class="input-group">
                                                    <label>ایمیل کاربر</label>
                                                    <input type="text" class="ltr" name="email"
                                                           value="{{ $task->email }}" placeholder="ایمیل کاربر">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label>
                                                    <input type="checkbox" name="got_acceptance_to_create_user"
                                                           value="on">
                                                    با ایشان برای ساخت اکانت کاربری هماهنگ کردم
                                                </label>
                                            </div>
                                            <div class="col-12">
                                                <label>
                                                    <input type="checkbox" name="mobile_verified" value="">
                                                    شماره موبایل تایید شده هست
                                                </label>
                                            </div>
                                            <div class="col-12">
                                                <label>
                                                    <input type="checkbox" name="send_login_info" value="">
                                                    نام کاربری و رمز برایشان پیامک شود؟
                                                </label>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn-primary w-100">ثبت</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{--                        active--}}
                        <div class="footer">
                            <div class="card-inline">
                                <div class="row">
                                    <form class="col-xl-8" method="POST"
                                          action="{{ route('bpm.sub-task.save', $task->id) }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $task->user_id }}">
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="card-text">هنوز مذاکره ای برای این تسک انجام نشده</span>
                                            </div>
                                            <div class="col-12 d-inline">
                                                <label class="ms-5">کانال پیگیری:</label>
                                                <label class="ms-3" style="color:#333333"><input type="radio"
                                                                                                 name="entrance_channel_type"
                                                                                                 value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Call->value }}"
                                                                                                 checked="">{{ \App\Modules\BPM\Enums\EntranceChannelType::Call->toPersian() }}
                                                </label>
                                                <label class="ms-3" style="color:#08b147"><input type="radio"
                                                                                                 name="entrance_channel_type"
                                                                                                 value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Whatsapp->value }}">{{ \App\Modules\BPM\Enums\EntranceChannelType::Whatsapp->toPersian() }}
                                                </label>
                                                <label class="ms-3" style="color:#555"><input type="radio"
                                                                                              name="entrance_channel_type"
                                                                                              value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Website->value }}">{{ \App\Modules\BPM\Enums\EntranceChannelType::Website->toPersian()  }}
                                                </label>
                                                <label class="ms-3" style="color:#7e15cb"
                                                       title="جلسه حضوری یا آنلاین"><input type="radio"
                                                                                           name="entrance_channel_type"
                                                                                           value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Meeting->value }}"> {{ \App\Modules\BPM\Enums\EntranceChannelType::Meeting->toPersian() }}
                                                </label>
                                                <label class="ms-3" style="color:#e40c73"><input type="radio"
                                                                                                 name="entrance_channel_type"
                                                                                                 value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Instagram->value }}">
                                                    {{ \App\Modules\BPM\Enums\EntranceChannelType::Instagram->toPersian() }}
                                                </label>
                                                <label style="color:#0ca2e4"><input type="radio"
                                                                                    name="entrance_channel_type"
                                                                                    value="{{ \App\Modules\BPM\Enums\EntranceChannelType::Telegram->value }}">{{ \App\Modules\BPM\Enums\EntranceChannelType::Telegram->toPersian() }}
                                                </label>
                                            </div>
                                            <div class="col-12">
                                            <textarea name="result" rows="2"
                                                      placeholder="توضیحات تماس و پیگیری کاربر را با دقت و کامل بنویسید"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <div class="input-group">
                                                    <label>فعال سازی پلن خصوصی <span class="d-none d-sm-inline">متخصص طراحی وب</span></label>
                                                    <select name="private_plan">
                                                        <option value="0">خیر</option>
                                                        <option value="55">اقساطی (۷ قسط): ۳.۷ میلیون تومان</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <label>تبدیل به </label>
                                                    <select name="workflow_id">
                                                        <option value="">نوع تسک</option>
                                                        @foreach($myTasksDTO->workflows() as $workflow)
                                                            <option
                                                                    value="{{ $workflow->id }}">{{ $workflow->name_fa }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <label>تغیر دوره </label>
                                                    <select name="product_id">
                                                        {{--                                                        @foreach($myTasksDTO->courses() ?? [] as $course)--}}
                                                        {{--                                                        <option value="{{ $course->id }}">{{ $course->title }}</option>--}}
                                                        <option value="1">دوره متخصص PHP</option>
                                                        {{--                                                        @endforeach--}}
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <label>ارجاع به </label>
                                                    <select name="refer_to">
                                                        @foreach($myTasksDTO->crmUsers() as $user)
                                                            <option
                                                                    value="{{ $user->id }}">{{ $user->real_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <label>اولویت: </label>
                                                    <select name="priority">
                                                        @foreach($myTasksDTO->taskPriorities() as $taskPriority)
                                                            <option
                                                                    value="{{ $taskPriority->value }}" {{ $taskPriority == $task->priority ? 'selected' : '' }}>{{ $taskPriority->toPersian() }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <label>دلیل شکست: </label>
                                                    <select name="failure_reason">
                                                        @foreach($task->workflow->failure_reason as $failureReason)
                                                            <option
                                                                    value="{{ $failureReason['id'] }}">{{ $failureReason['value'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 d-flex">
                                                <label class="ms-5">نیاز به پیگیری مجدد دارد؟</label>
                                                <label class="ms-3"><input type="radio" name="need_tracking" value="1">
                                                    بله</label>
                                                <label><input type="radio" name="need_tracking" value="0"> خیر</label>
                                            </div>
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn-primary w-100">ثبت</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <form method="post" action="{{ route('bpm.task.delete', $task->id) }}"
                                  class="card-inline flex-row-reverse align-items-center">
                                @csrf
                                @method('delete')
                                <button class="btn-secondary" type="submit">حذف تسک</button>
                                <label>
                                    <input type="checkbox" name="check">
                                    تایید حذف تسک
                                </label>
                            </form>
                        </div>
                    </div>

                    {{--                    @relativeInclude('partials._task-item')--}}
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add-task')
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-new-task-modal-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
