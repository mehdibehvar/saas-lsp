@extends('layouts.base')
@section('title', 'ریویوها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['ریویوها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-md-5 col-8','input_class' => ''])
                <div class="col-xl-2 col-md-3 col-4 me-auto">
                    <a href="#" data-jsc="modal#modal-add-review" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>ثبت
                        <span class="d-none d-sm-flex"> ریویوی جدید</span>
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($reviews as $review)
                    @relativeInclude('partials._review-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add')
@endsection
@section('footer')
    @include('Script::select2')


    <script type="module">
        $(document).ready(function () {
            $('#users_list').select2({
                ajax: {
                    url: '<?= route('api.users.list') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            with_chapter: true,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.real_name + " - " + item.email,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection

