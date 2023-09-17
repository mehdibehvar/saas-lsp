<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $employee->user?->avatar_url }}"
                 alt="{{ $employee->full_name }}">
            <div class="list-col">
                <span class="title">{{ $employee->full_name }}</span>
                <small class="subtitle">{{ 'تاریخ ورورد: '.$employee->created_at_in_persian }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col md">
                <span class="title">{{ $employee->position->name_fa }}</span>
                <small
                    class="subtitle"><?= $employee->contract_type->toPersian() . ' (' . $employee->salary_in_persian . ' میلیون تومان' . ')' ?></small>
            </div>
            <div class="list-col lg">
                <span class="title">
                    <span class="input-group w-100">
                        <span class="btn pt-2 tooltip-parent"
                              style="overflow:inherit ;max-width: inherit;width: 25% !important;">
                            {{ PERSIAN_NUMBER(rand(1,100)).'٪' }}
                            <span class="fw-700" style="color:rgb(127, 203, 89)">P</span>
                            <span class="tooltip-top" style="--bg:rgb(127, 203, 89)">Personality</span>
                        </span>
                        <span class="btn pt-2 tooltip-parent"
                              style="overflow:inherit ;max-width: inherit;width: 25% !important;">
                            {{ PERSIAN_NUMBER(rand(1,100)).'٪' }}
                            <span class="fw-700" style="color:rgb(158, 120, 255)">S</span>
                            <span class="tooltip-top" style="--bg:rgb(158, 120, 255)">Soft Skill</span>
                        </span>
                        <span class="btn pt-2 tooltip-parent"
                              style="overflow:inherit ;max-width: inherit;width: 25% !important;">
                            {{ PERSIAN_NUMBER(rand(1,100)).'٪' }}
                            <span class="fw-700" style="color:rgb(236, 182, 105)">H</span>
                            <span class="tooltip-top" style="--bg:rgb(236, 182, 105)">Hard Skill</span>
                        </span>
                        <span class="btn pt-2 tooltip-parent"
                              style="overflow:inherit ;max-width: inherit;width: 25% !important;">
                            {{ PERSIAN_NUMBER(rand(1,100)).'٪' }}
                            <span class="fw-700" style="color:rgb(104, 180, 246)">M</span>
                            <span class="tooltip-top" style="--bg:rgb(104, 180, 246)">Management</span>
                        </span>
                    </span>
                </span>
            </div>
        </div>
        @include('Component::progress-circle', ['percent' => rand(1,100)])
        <span class="title text-success d-none d-md-flex">فعال</span>
        <a href="tel:{{ $employee->mobile_in_persian }}" class="row-icon btn-circle sm si-phone"
           title="<?='موبایل: '.$employee->mobile_in_persian ?>"></a>
        <button class="row-icon btn-circle sm si-trophy" data-jsc="footer.footer-competency"></button>
        <a href="{{ route('hr.employees.edit', $employee->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="{{ route('core.user.resume.form', $employee->user_id) }}"
           class="row-icon btn-circle sm si-clipboard-check"></a>
    </div>
    <div class="footer footer-competency">
        <form
            class="card-inline row justify-content-between align-items-lg-start align-items-center flex-column flex-lg-row">
            <div class="col-lg-7">
                <div class="row">
                    <div class="col-lg-6 col-sm-6">
                        <div class="card text-pattern primary h-100">
                            <div class="header">
                                <i class="si-briefcase"></i>
                                مهارت‌های مدیریت
                            </div>
                            <div class="px-0">
                                <ul class="list hoverable-list inline p-xs">
                                    <li>
                                        <span>مهارت مذاکره</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6">
                        <div class="card text-pattern warning h-100">
                            <div class="header">
                                <i class="si-fire"></i>
                                مهارت‌های سخت
                            </div>
                            <div class="px-0">
                                <ul class="list hoverable-list inline p-xs">
                                    <li>
                                        <span>مهارت مذاکره</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6">
                        <div class="card text-pattern purple h-100">
                            <div class="header">
                                <i class="si-star"></i>
                                مهارت‌های نرم
                            </div>
                            <div class="px-0">
                                <ul class="list hoverable-list inline p-xs">
                                    <li>
                                        <span>مهارت مذاکره</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6">
                        <div class="card text-pattern success h-100">
                            <div class="header">
                                <i class="si-emotion-happy"></i>
                                ویژگی‌های شخصیتی
                            </div>
                            <div class="px-0">
                                <ul class="list hoverable-list inline p-xs">
                                    <li>
                                        <span>مهارت مذاکره</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0"
                                                   oninput="this.previousElementSibling.value = this.value">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5 col-sm-8">
                <div id="radar_multiple_series"></div>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-sm-3 col-lg-2 ms-auto">
                        <button type="submit" class="btn-primary w-100">
                            ذخیره
                            <i class="si-arrow-left-r"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
