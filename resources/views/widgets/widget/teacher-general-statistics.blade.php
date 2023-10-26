<section class="transparent" id="widget__teacher-general-statistics">
    <div class="card-info grid row row-fix">
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--primary)">
                <i class="icon si-video-queue-r md"></i>
                <div class="text">
                    <span class="title">{{ to_persian(rand(1,100)) }} دوره</span>
                    <div class="subtitle">
                        {{ to_persian(rand(1,100)) }} جلسه
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--success)">
                <i class="icon si-record md"></i>
                <div class="text">
                    <span class="title ">{{to_persian(rand(200,400))}} جلسه ضبط شده</span>
                    <div class="subtitle">
                        <span class="">{{to_persian(rand(5000,13000))}} ساعت دیده شده</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--warning)">
                <i class="icon si-comments-r md"></i>
                <div class="text">
                    <span class="title"> {{to_persian(rand(100,200))}} تاپیک, {{to_persian(rand(400,900))}} فیدبک</span>
                    <div class="subtitle">
                        @php
                            $score=4.5;
                        @endphp
                        <span class="">{{to_persian($score)}}</span>
                        @for($i=1;$i<=$score;$i++) <i class="icon si-star"></i>
                        @endfor
                        @if($score>floor($score))
                            <i class="icon si-star-slash"></i>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--danger)">
                <i class="icon si-cash-r md"></i>
                <div class="text">
                    <span class="title ">{{to_persian(rand(30,200))}} میلیون تومان درامد</span>
                    <div class="subtitle">
                        <span class="">{{to_persian(rand(22.5,82))}} میلیون تومان قابل برداشت</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
