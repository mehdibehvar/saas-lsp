<div class="header bg-primary-10 py-0 pe-0 ps-2">
    <div class="d-md-none d-sm-flex w-100">
        <div class="dropdown card-info">
            <div class="item active select dropdown-arrow">
            <span class="title fw-700">
                امروز
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
            </div>
            <div class="menu">
            <span class="title fw-700 cursor-pointer">
                عقب افتاده
                <span class="xs badge-danger rounded me-2">
                    {{ to_persian(rand(1,10)).'/'.to_persian(rand(20,40)) }}
                </span>
            </span>
                <span class="title fw-700 cursor-pointer">
                امروز
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
                <span class="title fw-700 cursor-pointer">
                فردا
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
                <span class="title fw-700 cursor-pointer">
                هفته
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
                <span class="title fw-700 cursor-pointer">
                ماه
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
                <span class="title fw-700 cursor-pointer">
                همه
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
            </div>
        </div>
        <div class="me-auto">ali</div>
    </div>
    <div class="d-none d-md-flex w-100 align-items-center pe-2">
        <div>
            <button class="btn-circle transparent si-search-r" type="button" data-tooltip="جستجو در همه تسک ها"
                    onclick="toggleClass(this, '.board-list.toggle', 'active')"></button>
            <a class="btn-circle transparent si-grid-14-r me-auto" data-tooltip="نمایش ستونی"
               href="{{ route('bpms.workflow.toScreen', ['type' => $type]) }}">
            </a>
        </div>
        <div class="card-info me-auto">
            <span class="item me-auto">
            <span class="title fw-700">
                همه
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
        </span>
            <span class="item">
            <span class="title fw-700">
                ماه
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
        </span>
            <span class="item active bg-primary-20">
            <span class="title fw-700">
                هفته
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
        </span>
            <span class="item">
            <span class="title fw-700">
                فردا
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
        </span>
            <span class="item">
            <span class="title fw-700">
                امروز
                <span class="xs badge-primary bg-primary-30 rounded me-2">
                    {{ to_persian(rand(1,10)) }}
                </span>
            </span>
        </span>
            <span class="item" style="--color-active: var(--danger)">
            <i class="icon si-clock-zzz-r"></i>
            <span class="title fw-700">
                عقب افتاده
                <span class="xs badge-danger rounded me-2">
                    {{ to_persian(rand(1,10)).'/'.to_persian(rand(20,40)) }}
                </span>
            </span>
        </span>
        </div>
    </div>
</div>
