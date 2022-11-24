@extends('app.default.layout.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="index.php" class="item active">
                    <i class="icon si-box"></i>
                    <div class="text d-none d-sm-flex">
                        <span class="title">دوره های جامع</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-list-ordered-r"></i>
                    <div class="text d-none d-sm-flex">
                        <span class="title">خرید های سرفصلی</span>
                    </div>
                </a>
                @include('app.default.components.general.search-box', ['parent_class' => 'item py-0 ps-3 me-auto','input_class' => ''])
            </div>
            <div class="content tab-content active">
                <div class="row row-lg row-fix-m">
                    @for($i=1;$i<=6;$i++)
                        @include('app.default.module.me.enrollments.partials._enrollment-item')
                    @endfor
                </div>
            </div>
            <div class="content tab-content">
                <div class="row row-lg row-fix-m">
                    <div class="col-xxl-8">
                        <div class="list lg inline hoverable-list bordered">
                            @for($i=1;$i<=6;$i++)
                                @include('app.default.module.me.enrollments.partials._enrollment-head-item')
                            @endfor

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
