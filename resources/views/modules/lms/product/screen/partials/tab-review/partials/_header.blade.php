<style>
    .emoji-rate-chart {
        display: -webkit-flex;
        display: flex;
        justify-content: end;
        flex-wrap: wrap;
        padding: calc(var(--gutter) * 3) 0 calc(var(--gutter) * 4);
        margin-top: -1px;
    }

    .emoji-rate-chart > * {
        display: -webkit-flex;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: calc(var(--gutter) / 2);
        padding: 0 calc(var(--gutter) * 3);
        border-right: solid 1px var(--secondary-5);
        margin-right: -1px;
    }

    .emoji-rate-chart > .full {
        align-items: start;
        flex-grow: 1;
    }

    .emoji-rate-chart :first-child {
        border-right: 0;
        margin-right: 0;
    }

    .emoji-rate-chart .icon {
        font-size: 50px;
        color: var(--secondary-50);
    }

    .emoji-rate-chart .count {
        font-size: 18px;
        color: var(--secondary-70);
    }
</style>
<div class="emoji-rate-chart padding mb-5 align-items-center justify-content-center justify-content-md-end">
    <div class="full w-100 w-md-fit align-items-center align-items-md-start mb-4 mb-md-0">
        <span class="t-title md">امتیازهای کاربران</span>
        <small class="t-subtitle">تاکنون {{ !is_null($reviews) ? to_persian(sizeof($reviews)) : '' }} کاربر امتیاز ثبت
            کرده‌اند</small>
    </div>
    <div>
        <i class="icon si-emotion-happy-r"></i>
        <span class="count">{{ isset($reviewsCount[5]) ? to_persian($reviewsCount[5]->count()) : '۰' }}</span>
    </div>
    <div>
        <i class="icon si-emotion-smile-r"></i>
        <span class="count">{{ isset($reviewsCount[4]) ? to_persian($reviewsCount[4]->count()) : '۰' }}</span>
    </div>
    <div>
        <i class="icon si-emotion-neutral-r"></i>
        <span class="count">{{ isset($reviewsCount[3]) ? to_persian($reviewsCount[3]->count()) : '۰' }}</span>
    </div>
    <div>
        <i class="icon si-emotion-sad-r"></i>
        <span class="count">{{ isset($reviewsCount[2]) ? to_persian($reviewsCount[2]->count()) : '۰' }}</span>
    </div>
    <div>
        <i class="icon si-emotion-wow-r"></i>
        <span class="count">{{ isset($reviewsCount[1]) ? to_persian($reviewsCount[1]->count()) : '۰' }}</span>
    </div>
</div>
