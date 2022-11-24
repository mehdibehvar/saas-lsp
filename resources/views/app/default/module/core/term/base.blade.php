@extends('app.default.layout.base')
@section('title', 'دسته بندی‌ها و برچسب‌ها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="index.php" class="item active">
                    <i class="icon si-share"></i>
                    <div class="text">
                        <span class="title">دسته بندی‌ها</span>
                    </div>
                </a>
                <a href="chapters.php" class="item">
                    <i class="icon si-tag-2"></i>
                    <div class="text">
                        <span class="title">برچسب‌ها</span>
                    </div>
                </a>
                @include('app.default.components.general.search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            @include('app.default.module.core.term.list-categories')
            @include('app.default.module.core.term.list-tags')
        </section>
    </div>
@endsection
