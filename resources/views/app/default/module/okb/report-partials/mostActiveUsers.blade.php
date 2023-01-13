<div class="content tab-content active">
    <div class="row">
        <div class="col-12 padding-x">
            <div class="row mb-4 padding-x">
                {{--TODO: handle datepicker in okb report page--}}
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
                <span class="title">کاربر</span>
            </div>
            <div class="list-col">
                <span class="title">تاپیک</span>
            </div>
            <div class="list-col md">
                <span class="title">لایک</span>
            </div>
            <div class="list-col">
                <span class="title">امتیاز</span>
            </div>
        </div>
    </div>
    @foreach($mostActiveUsers as $user)
        <div class="list-row type-text">
            <div class="content flex-wrap align-items-center">
                <div class="list-col flex-grow-1">
                    <span class="title">
                        <img class="avatar mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                        {{ $user['display_name'] }}
                    </span>
                </div>
                <div class="list-col">
                    <a href="{{ route('okb.topic.list', ['user_id' => $user['id']]) }}" class="title text-primary-dark">
                        {{ $user['topics']->count().' تاپیک' }}
                    </a>
                </div>
                <div class="list-col md">
                    <div class="avatar-stack d-flex align-items-center">
                        <span class="px-0 pt-1 d-inline-block mx-2">{{ $user['topics']->sum('likes') }}</span>
                        <i class="icon si-heart text-danger p-0 fs-20"></i>
                    </div>
                </div>
                <div class="list-col">
                    <span class="title">%</span>
                </div>
            </div>
        </div>
    @endforeach
</div>
