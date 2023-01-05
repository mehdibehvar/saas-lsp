<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ FAKER('course_icon') }}" style="color: {{ FAKER('color') }}"></i>
            <div class="list-col md">
                <span class="title">{{ FAKER('employees_position_fa') }}</span>
                <small class="subtitle">{{ FAKER('employees_position_en') }}</small>
            </div>
            <div class="separator"></div>
            <div class="list-col md">
                <span class="title">تیم</span>
                <small class="subtitle">{{ FAKER('employees_position_fa') }}</small>
            </div>
            <div class="separator si-dollar-circle-r"></div>
            <div class="list-col">
                <span class="title">{{ PERSIAN_NUMBER(rand(3,6)).' تا '.PERSIAN_NUMBER(rand(7,25)).' میلیون حقوق' }}</span>
                <small class="subtitle">{{ 'برای '.PERSIAN_NUMBER(rand(100,350)).' ساعت کار' }}</small>
            </div>
        </div>
        @if(rand(1,2) == 1)
            <span class="title text-success">درحال استخدام</span>
        @else
            <span class="title">استخدام غیرفعال</span>
        @endif
        <button class="row-icon btn-circle sm si-info" data-jsc="footer.footer-competency"></button>
        <a href="{{ route('hr.position.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
    <div class="footer footer-competency">
        <form class="card-inline row justify-content-between align-items-lg-start align-items-center flex-column flex-lg-row">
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
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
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
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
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
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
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
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت فروش</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت برنامه‌نویسی</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                    <li>
                                        <span>مهارت سئو</span>
                                        <div class="info">
                                            <output class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                            <input type="range" min="1" max="100" style="width: 75px" value="0" oninput="this.previousElementSibling.value = this.value">
                                            <i class="si-trash-r hoverable fs-18"></i>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5 col-sm-8">
                <canvas class="sticky-top" id="canvas" style="height: 400px; top: 170px"></canvas>
            </div>
        </form>
    </div>
</div>
