@extends('app.default.layout.base')
@section('title', 'اسناد حسابداری')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['اسناد حسابداری'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    <form action="{{ route('accounting.document.list') }}" class="row" data-jsc="submit-onChange">
                        <select name="type" id="type" class="sm" style="min-width: 120px">
                            <option value="">فیلتر نوع</option>
                            @foreach(\App\Modules\Accounting\Enums\DocumentType::cases() as $type)
                                <option value="{{ $type->value }}"
                                    {{ request('type') == $type->value ? 'selected' : '' }}>{{ $type->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                    @include('AppComponent::search-box', ['parent_class' => 'position-relative me-3','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="{{ route('accounting.document.add') }}" class="btn-outline-secondary sm btn-success">
                        ایجاد سند جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($documents as $document)
                    @relativeInclude('partials._document-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $documents->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
@endsection
