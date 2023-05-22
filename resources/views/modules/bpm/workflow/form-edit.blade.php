@extends('layouts.base')
@section('title', 'ویرایش فرایند')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-elements-4"></i>
                    <div class="text">
                        <span class="title">افزودن فرایند</span>
                    </div>
                </div>
                <div class="item py-0 me-auto">
                    <button type="submit" class="btn-primary sm">
                        <i class="si-diskette"></i>
                        ذخیره
                    </button>
                </div>
            </div>
            <div class="row pt-0 pt-md-4" style="padding-bottom: 500px">
                <div class="col-12 padding-x">
                    @relativeInclude('partials.section-info.base')
                    @relativeInclude('partials.section-variables.base')
                    @relativeInclude('partials.section-charts.base')
                    @relativeInclude('partials.section-steps.base')
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
