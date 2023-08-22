<div class="col-xxl-4 col-sm-6">
    <?php
    $route = '';
//    $routeSlug = route('me.enrollment.home', $enrollment->entity->slug);

    if(!is_null($enrollment->last_visited_chapter_id) and !is_null($enrollment->last_visited_item_id)){
        $route = route('me.enrollment.screen', [$enrollment->entity->id,$enrollment->last_visited_chapter_id ?? 0,$enrollment->last_visited_item_id ?? 0]);
    }
//    else{
//        $route = $routeSlug;
//    }
    ?>
    <div class="card-course" style="--theme: {{ $enrollment->entity->color != '' ? $enrollment->entity->color : 'var(--secondary-70)' }}">
        <span class="title lg pb-2">{{ $enrollment->entity->title }}</span>
        <div class="content">
            <div class="row justify-content-between">
                <div class="col-12">
                    <a href="{{ $route }}" class="btn-theme sm w-100">ادامه دوره</a>
                </div>
{{--                <div class="col-6">--}}
{{--                    <a href="{{ $routeSlug }}" class="btn-theme-outline sm w-100">مشاهده</a>--}}
{{--                </div>--}}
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
