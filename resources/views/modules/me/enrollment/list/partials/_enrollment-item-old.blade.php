<div class="col-xxl-4 col-sm-6">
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
    <div class="card-course" style="--theme: {{ $enrollment->product->color != '' ? $enrollment->product->color : 'var(--secondary-70)' }}">
        <span class="title lg pb-2">{{ $enrollment->product->title }}</span>
        <div class="content">
            <div class="row justify-content-between">
                <div class="col-6">
                    <a href="{{ $route }}" class="btn-theme sm w-100">ادامه دوره</a>
                </div>
                <div class="col-6">
                    <a href="{{ $routeSlug }}" class="btn-theme-outline sm w-100">مشاهده</a>
                </div>
            </div>
        </div>
        <div class="content">
            <span class="progress bg-white">
                <span style="width: {{ $enrollment->progress_percent.'%' }}"></span>
            </span>
            <span class="side-badge">{{ $enrollment->progress_percent_in_persian.'٪' }}</span>
        </div>
    </div>
</div>
