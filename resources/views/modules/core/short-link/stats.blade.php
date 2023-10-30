@extends('layouts.base')
@section('title', 'آمار لینک کوتاه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.shortlink.list') => 'کوتاه کننده لینک', 'آمار لینک کوتاه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content flex-column">
        <section class="bg-transparent">
            @relativeInclude('stat-partials._header')

            <div class="content bg-transparent">
                <div class="padding-x">

                    <div class="row">
                        <div class="col-12">
                            @relativeInclude('stat-partials._clicks')
                        </div>
                        <div class="col-lg-6">
                            @relativeInclude('stat-partials._referrers')
                        </div>
                        <div class="col-lg-6">
                            @relativeInclude('stat-partials._countries')
                        </div>
                        <div class="col-lg-6">
                            @relativeInclude('stat-partials._browsers')
                        </div>
                        <div class="col-lg-6">
                            @relativeInclude('stat-partials._devices')
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection

@relativeInclude('stat-partials._simplebar-scripts')
