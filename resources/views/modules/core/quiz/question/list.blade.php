<div class="col-12 d-flex align-items-center">
    <div class="title">{{ $questions->count() }} سوال (<span class="text-secondary-50">مجموع نمرات {{ $questions->sum('max_point') }}</span>)</div>
    <div class="me-auto">
        <div class="me-auto ltr me-md-0 dropdown btn-outline-secondary sm" data-jsc="dropdown">
            <span>افزودن سوال</span>
            <i class="si-plus-r"></i>
            <div class="menu rtl">
                <a href="#" data-jsc="modal#multi_choice">چند گزینه ای</a>
                <a href="#" data-jsc="modal#descriptive">تشریحی</a>
                <a href="#" data-jsc="modal#file">فایل</a>
                <a href="#" data-jsc="modal#likert">لیکرت</a>
                <a href="#" data-jsc="modal#repository">ریپازیتوری</a>
            </div>
        </div>
    </div>
</div>

<div class="col-12 mt-3">
    @foreach($questions as $question)
        @relativeInclude('partials._question-item')
    @endforeach
</div>

@section('modals')
    @include('Component::action-modal')
    @relativeInclude('types.descriptive')
    @relativeInclude('types.file')
    @relativeInclude('types.multi_choice')
    @relativeInclude('types.repository')
    @relativeInclude('types.likert')
@endsection
