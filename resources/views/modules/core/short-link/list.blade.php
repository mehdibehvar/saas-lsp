@extends('layouts.base')
@section('title', 'کوتاه کننده لینک')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کوتاه کننده لینک'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-2 col-sm-2 col-2 me-auto">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @forelse($shortLinks as $shortLink)
                        @relativeInclude('partials._link-item')
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $shortLinks->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal md" id="createCommunity">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._link-form', ['shortLink' => null])
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('select[name=domain]').select2({
                dir: 'ltr',
                ajax: {
                    url: '{{ route('core.shortlink.domains') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.name.replace('https://', '').replace('http://', ''),
                            };
                        });

                        return {
                            results: results,
                        };
                    }
                }
            });
        })
    </script>
@endpush
