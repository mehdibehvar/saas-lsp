@extends('layouts.base')
@section('title', 'لیست پاسخنامه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
            safe_route('core.quiz.list')=>'پرسشنامه‌ها',
            $title ? "پاسخنامه‌های {$title}" : "پاسخنامه‌ها"
        ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <form class="header row" action="{{ safe_route('core.quiz.answersheet.list') }}" data-jsc="submit-onChange">
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select name="user_id" class="select2-standard" data-template="users"
                            data-ajax-url="{{ safe_route('core.user.getForSelect') }}"
                            data-placeholder="فیلتر کاربران">
                        @if(request('user_id'))
                            <option hidden name="user_id" value="{{ request('user_id') }}"></option>
                        @endif
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select name="product_id" class="select2-standard"
                            data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                            data-placeholder="فیلتر محصولات">
                        @if(request('product_id'))
                            <option hidden name="product_id" value="{{ request('product_id') }}"></option>
                        @endif
                    </select>
                </div>
            </form>
            <div class="content">
                @forelse($answersheets as $answersheet)
                    @relativeInclude('partials._answersheet-item',['answersheet'=> $answersheet])
                @empty
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $answersheets->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
