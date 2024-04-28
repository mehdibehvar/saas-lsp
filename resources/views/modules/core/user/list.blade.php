@extends('layouts.base')
@section('title', 'کاربران')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کاربران'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-2','input_class' => 'start'])
                <div class="col-xl-3 col-sm-4 col-6 me-auto text-start">
                    <a href="#" data-jsc="modal#modal-create-user" class="btn-circle si-plus-square sm"
                       data-tooltip="ایجاد کاربر جدید">
                    </a>
                    <a href="{{ safe_route('core.user.import') }}" class="btn-circle sm si-import-2"
                       data-tooltip="ایمپورت دسته جمعی کاربران"></a>
                    @if(auth()->user()->hasPosition('platform_owner'))
                        <a href="{{ safe_route('core.role.list') }}" class="btn-circle si-shield-check sm"
                           data-tooltip="نقش‌های کاربری"></a>
                    @endif
                </div>
            </div>
            <div class="content">
                @foreach($users as $user)
                    @relativeInclude('partials._user-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $users->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add-user')
@endsection

