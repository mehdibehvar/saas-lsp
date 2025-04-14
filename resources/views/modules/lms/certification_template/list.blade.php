@extends('layouts.base')
@section('title', 'مدارک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['قالب‌ مدارک' ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-md-5 col-8','input_class' => ''])
                <div class="col-xl-2 col-md-3 col-4 me-auto">
                    <a href="{{ safe_route('lms.product.certification_template.create') }}"
                       class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>ایجاد
                    </a>
                </div>
            </div>
            <div class="content padding-x">
                @foreach($data['CertificationTemplateIndexData']->result as $certificationTemplate)
                    @relativeInclude('partials._certification_template-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $data['CertificationTemplateIndexData']->result->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
