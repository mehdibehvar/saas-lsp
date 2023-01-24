@extends('app.default.layout.base')
@section('title', 'wp-importer')

@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">محتوای شما در سایت وردپرسی</span>
                    </div>
                </div>
            </div>
            <div class="content padding-y">
                <form method="post" action="{{ route('core.wp.importer.store') }}" class="list-row-simple collapse collapsed mb-5">
                    @csrf
                    <div class="row align-items-center">
                        <div class="col-md-2 d-none d-md-inline">
                            <button class="w-100 btn-success" type="submit">
                                <i class="si-arrow-right-r"></i>
                                Connect
                            </button>
                        </div>
                        <div class="col-md-5 col-12">
                            <div class="input-group ltr">
                                <label>API Key</label>
                                <input type="text" name="api_key" value="{{ $site->api_key ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-5 col-12">
                            <div class="input-group ltr">
                                <label>WP Site Url</label>
                                <input type="text" name="site_url" placeholder="https://www.7learn.com" value="{{ $site->site_url ?? '' }}">
                            </div>
                        </div>
                        <div class="col-sm-4 d-inline d-md-none">
                            <button class="w-100 btn-success" type="submit">
                                <i class="si-arrow-right-r"></i>
                                Connect
                            </button>
                        </div>
                    </div>
                </form>
                @foreach($timelines as $name => $timeline)
                    @relativeInclude('partials._timeline')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection
