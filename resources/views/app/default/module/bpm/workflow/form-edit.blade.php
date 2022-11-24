@extends('app.default.layout.base')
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
            <form class="content padding ajax-form" method="post" action="/save">
                <div class="row pt-0 pt-md-4" style="padding-bottom: 500px">
                    <div class="col-12 padding-x">
                        @include('app.default.module.bpm.workflow.partials.section-info.base')
                        @include('app.default.module.bpm.workflow.partials.section-variables.base')
                        @include('app.default.module.bpm.workflow.partials.section-charts.base')
                        @include('app.default.module.bpm.workflow.partials.section-steps.base')
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
    <script>
        $('.select-js-can-create-tasks').magicSuggest({
            placeholder: 'افراد مورد نظر را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-can-management-tasks').magicSuggest({
            placeholder: 'افراد مورد نظر را انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-position').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-icon').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-authorized-persons').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-event').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-step').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-process-steps-template').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
