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
                <a href="{{ route('lms.teacher.list') }}" class="item">
                    <i class="icon si-user-square"></i>
                    <div class="text">
                        <span class="title">مدرسین</span>
                    </div>
                </a>
                <a href="{{ route('lms.mentor.list') }}" class="item active">
                    <i class="icon si-user-circle"></i>
                    <div class="text">
                        <span class="title">منتورها</span>
                    </div>
                </a>
                <a href="" data-jsc="modal#modal-add-mentor" class="btn-circle sm si-plus-square me-auto"></a>
                @include('Component::search-box', ['parent_class' => 'item py-0','input_class' => 'start'])
            </div>
            <div class="content tab-content active">
                @foreach($mentors as $mentor)
                    @relativeInclude('partials._mentor-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $mentors->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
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
