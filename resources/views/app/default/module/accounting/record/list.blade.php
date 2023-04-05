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
                    <form action="{{ route('accounting.record.list') }}" class="row" data-jsc="submit-onChange">
                        <div class="col-6">
                            <select name="type" id="type" class="sm">
                                <option value="">فیلتر نوع</option>
                                @foreach(\App\Modules\Accounting\Enums\RecordType::cases() as $record)
                                    <option value="{{ $record->value }}"
                                        {{ request('type') == $record->value ? 'selected' : '' }}>{{ $record->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <select name="status" id="status" class="sm">
                                <option value="">فیلتر وضعیت</option>
                                @foreach(\App\Modules\Accounting\Enums\RecordStatus::cases() as $status)
                                    <option value="{{ $status->value }}"
                                        {{ request('status') == $status->value ? 'selected' : '' }}>{{ $status->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative me-3','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="#" data-jsc="modal#createCoding" class="btn-outline-secondary sm btn-success">
                        ایجاد سند جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($records as $record)
                    @relativeInclude('partials._record-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $records->appends(request()->all())->links('AppComponent::pagination') }}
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
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['record' => null])
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection
