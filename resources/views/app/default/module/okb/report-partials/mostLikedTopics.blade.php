<div class="content tab-content">
    <div class="row">
        <div class="col-12 padding-x">
            {{--TODO: handle datepicker in okb report page--}}
            <div class="row mb-4 padding-x">
                <div class="col-md-2 col-sm-4 col-6 me-auto">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                </div>
                <div class="col-md-2 col-sm-4">
                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                </div>
            </div>
        </div>
    </div>
    <div class="list-row head">
        <div class="content align-items-center">
            <div class="list-col flex-grow-1">
                <span class="title">تاپیک</span>
            </div>
            <div class="list-col md">
                <span class="title">نویسنده</span>
            </div>
            <div class="list-col">
                <span class="title">لایک</span>
            </div>
            <div class="list-col">
                <span class="title">تاریخ</span>
            </div>
        </div>
    </div>
    @foreach($topics->take(10) as $topic)
        <div class="list-row type-text">
            <div class="content flex-wrap align-items-center">
                <div class="list-col flex-grow-1">
                    <a href="{{ route('okb.topic.screen', $topic->id) }}" class="title text-primary-dark truncate">
                        <i class="si-chart-bar"></i>
                        {{ $topic->title }}
                    </a>
                </div>
                <div class="list-col md">
                    <a href="#" class="title text-primary-dark">
                        <img class="mt-0 avatar" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="{{ FAKER('full_name') }}">
                        {{ $topic->creator->display_name }}
                    </a>
                </div>
                <div class="list-col">
                    <div class="avatar-stack d-flex align-items-center">
                        <span class="px-0 pt-1 d-inline-block mx-2">{{ $topic->likes }}</span>
                        <i class="icon si-heart text-danger p-0 fs-20"></i>
                    </div>
                </div>
                <div class="list-col">
                    <span class="title">{{ verta($topic->created_at)->format('%d %B Y') }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>
