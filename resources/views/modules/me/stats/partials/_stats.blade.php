<div class="card-info grid row row-fix mb-2 mb-sm-0">
    <div class="col-xl-3 col-6">
        <div class="item lg active" style="--color-active: var(--primary)">
            <i class="icon si-video-queue"></i>
            <div class="text">
                <span class="title">{{ to_persian($coursesCount).' دوره' }}</span>
                <span class="subtitle d-none d-md-flex">ثبت نام شده</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="item lg active" style="--color-active: var(--warning)">
            <i class="icon si-comment-2-question"></i>
            <div class="text">
                <span class="title">{{ to_persian($questionsCount).' سوال' }}</span>
                <span class="subtitle d-none d-md-flex">پرسیده شده</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="item lg active" style="--color-active: var(--success)">
            <i class="icon si-comment-2-text"></i>
            <div class="text">
                <span class="title">{{ to_persian($commentsCount).' نظر' }}</span>
                <span class="subtitle d-none d-md-flex">مطرح‌شده</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="item lg active" style="--color-active: var(--danger)">
            <i class="icon si-heart"></i>
            <div class="text">
                <span class="title">{{ to_persian($daysWith7learn).' روز' }}</span>
                <span class="subtitle d-none d-md-flex">با سون لرن</span>
            </div>
        </div>
    </div>
</div>
