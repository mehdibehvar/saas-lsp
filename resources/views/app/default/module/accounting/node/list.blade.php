@extends('app.default.layout.base')
@section('title', 'نودهای حسابداری')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['نودهای حسابداری'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    <form action="{{ route('accounting.node.list') }}" class="ms-3" data-jsc="submit-onChange">
                        <select name="type" id="type" class="sm">
                            <option value="">فیلتر نوع</option>
                            @foreach(\App\Modules\Accounting\Enums\CodingNodeType::cases() as $type)
                                <option value="{{ $type->value }}"
                                    {{ request('type') == $type->value ? 'selected' : '' }}>{{ $type->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                    <form action="{{ route('accounting.node.list') }}" class="ms-3" data-jsc="submit-onChange">
                        <select name="bedOrBes" id="bedOrBes" class="sm">
                            <option value="">انتخاب کنید</option>
                            @foreach(\App\Modules\Accounting\Enums\CodingNodeBesOrBed::cases() as $bedOrBes)
                                <option value="{{ $bedOrBes->value }}"
                                    {{ request('bedOrBes') == $bedOrBes->value ? 'selected' : '' }}>{{ $bedOrBes->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="#" data-jsc="modal#createNode" class="btn-outline-secondary sm btn-success">
                        ایجاد حساب جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($nodes as $node)
                    @relativeInclude('partials._node-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $nodes->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createNode">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['node' => null])
            </div>
        </div>
    </div>
@endsection
