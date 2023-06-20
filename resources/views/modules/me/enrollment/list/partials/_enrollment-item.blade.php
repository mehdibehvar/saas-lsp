<?php
$route = '';
$routeSlug = route('me.enrollment.home', $enrollment->product->slug);
if(!is_null($enrollment->last_visited_chapter) && !is_null($enrollment->last_visited_item)){
    $route = route('me.enrollment.screen', [$enrollment->product->id,$enrollment->last_visited_chapter?->id ?? 0,$enrollment->last_visited_item?->id ?? 0]);
}
else{
    $route = $routeSlug;
}
?>
<div class="col-xxl-4 col-sm-6">
    <section class="h-100 gap-0 bg-secondary-5">
        <div class="header p-0 card-info border-0 position-relative bg-secondary-5">
            <div class="item">
                <div class="text">
                    <span class="title">{{ $enrollment->product->title }}</span>
                </div>
            </div>
        </div>
        <div class="content padding-x bg-secondary-5">
            <div class="row justify-content-between align-items-center">
                <div class="col-6">
                    <a href="{{ $route }}" class="btn-primary sm w-100">ادامه دوره</a>
                </div>
                <div class="col-6">
                    <a href="{{ $routeSlug }}" class="btn sm w-100">مشاهده</a>
                </div>
            </div>
        </div>
        <div class="padding-x padding-bottom">
            <section class="bg-secondary-85 no-header">
                <div class="content padding-x bg-secondary-85">
                    <span class="title text-white padding-bottom">{{ 'میزان پیشرفت من: ('.$enrollment->progress_percent_in_persian.'٪)' }}</span>
                    <div class="progress lg">
                        <span style="width:{{ $enrollment->progress_percent.'%' }}"></span>
                    </div>
                </div>

            </section>
        </div>
    </section>
</div>
