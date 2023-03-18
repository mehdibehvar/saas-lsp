@extends('app.default.layout.base')
@section('title', 'کدینگ حسابداری')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['کدینگ حسابداری'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    <form action="{{ route('accounting.coding.list') }}" class="ms-3" data-jsc="submit-onChange">
                        <select name="group" id="group" class="sm">
                            <option value="">فیلتر وضعیت</option>
                            @foreach(\App\Modules\Accounting\Enums\AccountGroups::cases() as $group)
                                <option value="{{ $group->value }}"
                                    {{ request('group') == $group->value ? 'selected' : '' }}>{{ $group->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="#" data-jsc="modal#createCoding" class="btn-outline-secondary sm btn-success">
                        ایجاد کدینگ جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($codings as $coding)
                    @relativeInclude('partials._coding-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $codings->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createCoding">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن کدینگ</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['coding' => null])
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')
    <script>
        $('.select-js').magicSuggest({
            placeholder: 'انتخاب کنید',
            cls: 'select-js w-100',
            single: true
        });
    </script>
@endsection
