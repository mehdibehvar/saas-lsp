@extends('layouts.base')
@section('title', 'درختواره حساب‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['درختواره حساب‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('Component::search-box', ['parent_class' => 'position-relative search-js','input_class' => ''])
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @if($accounts->count() > 0)
                        @foreach($accounts as $account)
                            @relativeInclude('partials._account-item', ['account' => $account])
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </div>
                <div class="mt-4 d-flex padding">
                    <div class="me-auto d-flex align-items-center">
                        <form action="{{ safe_route('accounting.account.export') }}" class="ms-2" method="post">
                            @csrf
                            <button class="btn-primary sm">
                                <i class="si-import-r"></i>
                                اکسپورت اطلاعات
                            </button>
                        </form>
                        <button type="button" class="btn-success sm" data-jsc="modal#import">
                            <i class="si-export-r"></i>
                            ایمپورت اطلاعات
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    @relativeInclude('partials._modal-import-form')
@endsection

@section('footer')
<script src="{{ Vite::asset('resources/assets/js/pages/accounting-script.js')}}" type="module"></script>
@endsection
