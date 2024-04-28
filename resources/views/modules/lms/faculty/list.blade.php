@extends('layouts.base')
@section('title', 'منتورها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['هیئت علمی'])
        @endcomponent
    @endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                @foreach(\App\Modules\LMS\Faculty\Enums\FacultyType::cases() as $case)
                    <a href="{{ safe_route('lms.faculty.list', ['type' => strtolower($case->name)]) }}" class="item {{request('type') === strtolower($case->name) ? 'active' : ''}}">
                        <i class="icon si-user-square"></i>
                        <div class="text">
                            <span class="title">{{ $case->toPersian().' ها' }}</span>
                        </div>
                    </a>
                @endforeach
                @include('Component::search-box', [
                    'parent_class' => 'item py-0 me-auto',
                    'input_class' => 'start',
                ])
            </div>
            <div class="content tab-content active">
                @foreach($faculty as $user)
                    @relativeInclude('partials._faculty-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $faculty->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

