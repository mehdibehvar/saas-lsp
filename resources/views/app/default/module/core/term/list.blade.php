@extends('app.default.layout.base')
@section('title', 'دسته بندی‌ها و برچسب‌ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('core.term.list', ['type' => 'category', 'module' => request()->get('module')]) }}"
                   class="item @if(request()->get('type') == 'category') active @endif">
                    <i class="icon si-share"></i>
                    <div class="text">
                        <span class="title">دسته بندی‌ها</span>
                    </div>
                </a>
                <a href="{{ route('core.term.list', ['type' => 'tag', 'module' => request()->get('module')]) }}"
                   class="item @if(request()->get('type') == 'tag') active @endif">
                    <i class="icon si-tag-2"></i>
                    <div class="text">
                        <span class="title">برچسب‌ها</span>
                    </div>
                </a>
                @include('AppComponent::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            @relativeInclude('list-terms')
        </section>
    </div>
@endsection
