<form class="modal lg" id="modal-add-task" method="post" action="{{ route('bpms.task.create') }}"
      data-after-success="refresh" data-jsc="ajax-form">
    @csrf
    <input type="hidden" name="type" value="{{ request()->get('type') }}">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            ایجاد تسک جدید فروش
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="row">
                <div class="col-12">
                    <label class="ms-5">کانال پیگیری:</label>
                    <label class="ms-3" style="color:#333333"><input type="radio"
                                                                     name="entrance_channel_type"
                                                                     value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Call->value }}"
                                                                     checked="">{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Call->toPersian() }}
                    </label>
                    <label class="ms-3" style="color:#08b147"><input type="radio"
                                                                     name="entrance_channel_type"
                                                                     value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Whatsapp->value }}">{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Whatsapp->toPersian() }}
                    </label>
                    <label class="ms-3" style="color:#555"><input type="radio"
                                                                  name="entrance_channel_type"
                                                                  value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Website->value }}">{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Website->toPersian()  }}
                    </label>
                    <label class="ms-3" style="color:#7e15cb"
                           title="جلسه حضوری یا آنلاین"><input type="radio"
                                                               name="entrance_channel_type"
                                                               value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Meeting->value }}"> {{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Meeting->toPersian() }}
                    </label>
                    <label class="ms-3" style="color:#e40c73"><input type="radio"
                                                                     name="entrance_channel_type"
                                                                     value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Instagram->value }}">
                        {{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Instagram->toPersian() }}
                    </label>
                    <label style="color:#0ca2e4"><input type="radio"
                                                        name="entrance_channel_type"
                                                        value="{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Telegram->value }}">{{ \App\Core\BPMS\Shared\Enums\EntranceChannelType::Telegram->toPersian() }}
                    </label>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>فرایند</label>
                        <select name="workflow">
                            @foreach($workflows as $workflow)
                                <option value="{{ $workflow->id }}">{{ $workflow->name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>دوره</label>
                        <select name="product_id">
                            {{--                                                        @foreach($myTasksDTO->courses() ?? [] as $course)--}}
                            {{--                                                        <option value="{{ $course->id }}">{{ $course->title }}</option>--}}
                            <option value="1">دوره متخصص PHP</option>
                            {{--                                                        @endforeach--}}
                        </select>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="input-group">
                        <label class="min-w-fit">مسئول پیگیری:</label>
                        <select name="owner_id">
                            @foreach($myTasksDTO->crmUsers() as $user)
                                <option value="{{ $user->id }}">{{ $user->real_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="full_name">
                        <label>نام کاربر</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="mobile" class="ltr">
                        <label>موبایل</label>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="input">
                        <input type="text" name="email" class="ltr">
                        <label>ایمیل</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="input textarea">
                        <textarea name="result" rows="2"></textarea>
                        <label>توضیحات تماس و پیگیری کاربر را با دقت و کامل بنویسید</label>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <label class="ms-5">نیاز به پیگیری مجدد دارد؟</label>
                    <label class="ms-3"><input type="radio" name="need_tracking" value="1"> بله</label>
                    <label><input type="radio" name="need_tracking" value="0"> خیر</label>
                </div>
                <div class="col-md-6">
                    <div class="input">
                        <label>تاریخ پیگیری بعدی</label>
                        <input type="text" name="next_action_date" class="datepicker ltr">
                    </div>
                    <div class="input-group">
                        <label>دلیل پایان مذاکره؟ </label>
                        <select name="failure_reason">
                            <option value="">انتخاب کنید</option>
                            <option value="PRICE">مربوط به قیمت</option>
                            <option value="CANCLED">انصراف از ثبت نام</option>
                            <option value="NO_TIME">نداشتن زمان کافی برای یادگیری</option>
                            <option value="ANOTHER_COURSE">تهیه کردن یک دوره دیگر</option>
                            <option value="USER_UNAVAILABLE">عدم پاسخگویی کاربر</option>
                            <option value="NO_CHAPTER_SALES">نبودن فروش سرفصلی</option>
                            <option value="BAD_EXPERIENCE">تجربه بد قبلی</option>
                            <option value="PRODUCT_NOT_EXIST">موجود نبودن محصول</option>
                            <option value="PREFER_ONSITE_COURSE">دوره حضوری را ترجیح می دهند</option>
                            <option value="OTHER">بقیه موارد</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <button class="btn-primary px-5 me-auto">انجام</button>
        </div>
    </div>
</form>
