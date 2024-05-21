@extends('layouts.base')
@section('title', 'تنظیمات سوییچر')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات سوییچر'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <div class="tab item active">
                    <i class="icon si-server-2-r"></i>
                    <div class="text">
                        <span class="title">دیتابیس</span>
                    </div>
                </div>
            </div>
            <div class="content padding tab-content active">
                <form class="ajax-form mt-2" method="post" action="{{ route('core.switcher.change-active-database') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <input type="hidden" name="module" value="switcher">
                    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                    <div class="row mb-3 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-700 d-block">دیتابیس فعال</label>
                        </div>

                        <div class="col-sm-4">
                            <select
                                class="ltr form-control"
                                name="database">
                                <option value="">Default</option>
                                @if(count($databases))
                                    @foreach($databases as $database)
                                        @php($isSelected = $database['active'] == true)
                                        <option
                                            value="{{$database['slug']}}" {{ $isSelected ? 'selected' : '' }}>{{ $database['label'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="row my-3 align-items-center">
                            <div class="col-12">
                                <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                            </div>
                        </div>
                </form>

            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
@endsection

