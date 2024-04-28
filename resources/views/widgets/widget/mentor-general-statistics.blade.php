<section class="transparent" id="widgetMentorGeneralStatistics">
    <div class="card-info grid row row-fix">
        <div class="col-xl-3 col-6">
            <div class="item sm active" style="--color-active: var(--primary)">
            <i class="icon si-user-arrow-bottom-r fs-24"></i>
                <div class="text">
                    <span class="title">محسن موحد</span>
                    <div class="subtitle">
                        <span >منتور {{to_persian(rand(1,10))}}  دوره</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <div class="item sm active" style="--color-active: var(--success)">
            <i class="icon si-comments-2-r fs-24"></i>
                <div class="text">
                    <span class="title">{{to_persian(rand(150,300))}}  پاسخ</span>
                    <div class="subtitle">
                        <span>برای {{to_persian(rand(150,200))}}  تاپیک</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <div class="item sm active" style="--color-active: var(--warning)">
            <i class="icon si-comments-r fs-24"></i>
                <div class="text">
                    <span class="title"> {{to_persian(rand(15,100))}}  تاپیک حل شده</span>
                    <div class="subtitle">
                        <span >{{to_persian(rand(15,100))}} تاپیک بسته شده</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <a href="{{ safe_route('my-points',2) }}" class="item sm active justify-content-between" style="--color-active: var(--danger)">
            <i class="icon si-user-arrow-bottom-r fs-24"></i>
                <div class="text">
                    <span class="title text-center">xp</span>
                    <div class="subtitle text-center">
                        <span >{{to_persian(rand(100,250))}}</span>
                    </div>
                </div>
                <div class="text">
                    <span class="title text-center">ip</span>
                    <div class="subtitle text-center">
                        <span >{{to_persian(rand(200,440))}}</span>
                    </div>
                </div>
                <div class="text">
                    <span class="title  text-center">lp</span>
                    <div class="subtitle text-center">
                        <span >{{to_persian(rand(200,350))}}</span>
                    </div>
                </div>


            </a>
        </div>
    </div>
</section>
