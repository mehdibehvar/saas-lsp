@extends('app.default.layout.base')
@section('title', 'ریویوها')
@section('content')
{{--    @if($errors->any())--}}
{{--        @dd($errors->all())--}}
{{--    @endif--}}
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-md-5 col-8','input_class' => ''])
                <div class="col-xl-2 col-md-3 col-4 me-auto">
                    <a href="#" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>ثبت
                        <span class="d-none d-sm-flex"> ریویوی جدید</span>
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $reviews[0]?->user->real_name }}">
                            <div class="list-col">
                                <span class="title">{{ $reviews[0]?->user->real_name }}</span>
                                <small class="subtitle">ثبت شده در {{ $reviews[0]?->created_at_in_persian }}</small>
                            </div>
                            <div class="separator si-star-r d-none d-md-flex"></div>
                            <div class="list-col sm">
                                <small class="subtitle">امتیاز</small>
                                <span class="title">{{ $reviews[0]?->rate_in_persian }}</span>
                            </div>
                            <div class="list-col lg">
                                <small class="subtitle">دوره</small>
                                <span class="title">{{ $reviews[0]?->product->title }}</span>
                            </div>
                        </div>
                        <span class="title text-success d-none d-lg-flex">{{ $reviews[0]?->status_in_persian }}</span>
                        <a href="" class="row-icon active btn-circle sm si-comment-text"></a>
                    </div>
                    <div class="footer active">
                        <form class="card-inline row ajax-form" method="post" action="{{ route('lms.review.update', $reviews[0]->id ?? 0) }}">
                            @csrf
                            @method('put')
                            <div class="col-sm-6">
                                <select name="rate" name="rate">
                                    <option value="" selected="selected">انتخاب کنید ...</option>
                                    @foreach($reviewRate as $rate)
                                        <option value="{{ $rate->value }}" {{ $reviews[0]?->rate == $rate->value ? 'selected' :''  }}>{{ $rate->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <select name="status">
                                    @foreach($reviewStatus as $status)
                                        <option value="{{ $status->value }}" {{ $reviews[0]?->status == $status->value ? 'selected' :''  }}>{{ $status->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="comment">{{ $reviews[0]?->comment }}</textarea>
                                    <label>توضیحات درخواست کاربر را بنویسید</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="criticism">{{ $reviews[0]?->criticism }}</textarea>
                                    <label>اگر کاربر نقدی به دوره داشته بنویسید</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <input type="text" class="ltr" name="audio_url" value="{{ $reviews[0]?->audio_url }}" placeholder="فایل صوتی ریویو">
                                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <input type="text" class="ltr" name="video_url" value="{{ $reviews[0]?->video_url }}" placeholder="فایل ویدیویی ریویو">
                                    <a href="https://7learn.com/uploader/" class="btn si-export-r"></a>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-3 me-auto">
                                <button class="btn-primary w-100">ثبت تغییرات</button>
                            </div>
                        </form>
                    </div>
                </div>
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
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-courses').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
