<div class="content tab-content active">
    <div class="row row-fix-m pb-2 pb-sm-4 align-items-center">
        <div class="col-lg-2 col-sm-3 col-6">
            <button class="btn-success sm w-100" onclick="toggleClass(this, '.list-row-simple', 'collapsed')">
                <i class="si-plus-r"></i>
                افزودن
            </button>
        </div>
        <div class="col-6 d-flex d-sm-none me-auto ltr">
            <button class="btn-circle sm si-filter-2 filter-btn"></button>
        </div>
        <div class="col-xxl-2 col-lg-3 col-sm-4 col-8 d-none d-sm-flex filter-content">
            <select name="" id="" class="sm">
                <option value="-1">کارهای دسته‌جمعی</option>
                <option value="delete">پاک کردن</option>
            </select>
        </div>
        <div class="col-lg-1 col-sm-2 col-4 d-none d-sm-flex filter-content">
            <button class="w-100 btn-outline-danger sm">اجرا</button>
        </div>
        <div class="col-xxl-7 col-lg-6 d-none d-lg-flex">
            {{ $paginateTerms->appends(request()->all())->links('Component::pagination') }}
        </div>
    </div>
    @relativeInclude('partials._form-add-term')
    <div class="row mx-0 overflow-x-scroll">
        <div class="col px-0">
            <div class="list-row head">
                <div class="content align-items-center">
                    <input type="checkbox" name="" class="ms-4">
                    <div class="list-col lg flex-grow-1">
                        <span class="title">نام</span>
                    </div>
                    <div class="list-col sm align-items-center">
                        <span class="title">والد</span>
                    </div>
                    <div class="list-col md align-items-center">
                        <span class="title">مربوط به</span>
                    </div>
                    <div class="list-col xs me-auto">
                        <span class="title justify-content-center">تعداد</span>
                    </div>
                    @if(request()->get('module') == 'shop')
                        <div class="list-col xs me-auto">
                            <span class="title justify-content-center">ویژگی</span>
                        </div>
                    @endif
                </div>
            </div>
            @foreach ($paginateTerms as $term)
                @relativeInclude('partials._term-item', ['term' => $term])
            @endforeach
        </div>
    </div>
    <div class="row row-fix-m">
        <div class="col-12 pt-4">
            {{ $paginateTerms->appends(request()->all())->links('Component::pagination') }}
        </div>
    </div>
</div>
